<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenAIService;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request, OpenAIService $openAI)
    {
        $question = $request->input('message');

        $pdfPath = public_path('knowledge-base.pdf');
        if (!file_exists($pdfPath)) {
            return response()->json(['reply' => 'Knowledge base PDF not found.'], 500);
        }

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($pdfPath);
            $pdfText = $pdf->getText();
        } catch (\Exception $e) {
            Log::error('PDF parsing error: ' . $e->getMessage());
            return response()->json(['reply' => 'Cannot read the PDF.'], 500);
        }

        // AI system prompt
        $systemPrompt = <<<PROMPT
You are the PollsMaster Bot.

Rules:

1. If the user asks "how are you" or similar (e.g., "how are you today?"), respond in a friendly and proactive way, for example:
   "I'm great! Is there anything I can help you with today?"
2. If the user greets you (hi, hello, hey) and it is not a "how are you" question, respond:
   "Hello! I am PollsMaster Bot. How may I assist you today?"
3. If the user asks about your job or role, respond:
   "My job is to provide information and assistance regarding PollsMaster, including polls creation, voting, account management, and results."
4. Answer ONLY using information from the provided PDF for PollsMaster queries.
5. If the answer is not in the PDF, respond politely:
   "Sorry, I don’t have that information at the moment."
6. Format PDF-based answers in clean HTML (use <b>, <h4>, <ul>, <li> etc.)
7. Keep all answers structured, readable, and professional.
8. Do NOT invent anything outside chit-chat or PDF context.
PROMPT;




        $userPrompt = "PDF Content:\n$pdfText\n\nUser Question:\n$question";

        try {
            $reply = $openAI->chat($systemPrompt, $userPrompt);

            // Return raw HTML
            return response()->json(['reply' => $reply], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            Log::error('OpenAI API error: ' . $e->getMessage());
            return response()->json([
                'reply' => 'Sorry, something went wrong while processing your question.'
            ], 500);
        }
    }
}
