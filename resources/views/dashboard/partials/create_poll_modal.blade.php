{{-- Create Poll Modal --}}
<div class="modal fade pm-modal" id="createPollModal" tabindex="-1" aria-labelledby="createPollLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;border-radius:.75rem;background:var(--pm-primary-50);
                                display:flex;align-items:center;justify-content:center;
                                color:var(--pm-primary);font-size:1.25rem;">
                        <i class="fas fa-poll-h"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="createPollLabel">Create New Poll</h5>
                        <p class="mb-0" style="font-size:.8125rem;color:var(--pm-gray-500);">
                            Fill in the details and publish
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="createPollForm">
                    @csrf

                    {{-- Question --}}
                    <div class="mb-3">
                        <label class="pm-label" for="poll-question">
                            Question <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="poll-question" name="question" class="pm-input"
                               placeholder="What would you like to ask?" required maxlength="255">
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="pm-label" for="poll-description">
                            Description
                            <span style="font-size:.8rem;font-weight:400;color:var(--pm-gray-400);">(optional)</span>
                        </label>
                        <textarea id="poll-description" name="description" class="pm-input"
                                  rows="2" placeholder="Add more context…" maxlength="1000"
                                  style="resize:vertical;"></textarea>
                    </div>

                    {{-- Category --}}
                    <div class="mb-3">
                        <label class="pm-label" for="poll-category">Category</label>
                        <select id="poll-category" name="category_id" class="pm-input"
                                style="appearance:none;cursor:pointer;">
                            <option value="">No category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Options --}}
                    <div class="mb-3">
                        <label class="pm-label">
                            Options <span class="text-danger">*</span>
                            <span style="font-size:.8rem;font-weight:400;color:var(--pm-gray-400);">(2–10)</span>
                        </label>
                        <div id="optionsWrapper">
                            <div class="input-group mb-2 option-row">
                                <input type="text" name="options[]" class="form-control pm-input"
                                       placeholder="Option 1" required
                                       style="border-radius:.625rem 0 0 .625rem;border-right:none;">
                                <span class="input-group-text"
                                      style="background:var(--pm-gray-50);border:1.5px solid var(--pm-gray-200);
                                             border-left:none;border-radius:0 .625rem .625rem 0;
                                             color:var(--pm-gray-400);font-size:.85rem;">1</span>
                            </div>
                            <div class="input-group mb-2 option-row">
                                <input type="text" name="options[]" class="form-control pm-input"
                                       placeholder="Option 2" required
                                       style="border-radius:.625rem 0 0 .625rem;border-right:none;">
                                <span class="input-group-text"
                                      style="background:var(--pm-gray-50);border:1.5px solid var(--pm-gray-200);
                                             border-left:none;border-radius:0 .625rem .625rem 0;
                                             color:var(--pm-gray-400);font-size:.85rem;">2</span>
                            </div>
                        </div>
                        <button type="button" id="addOptionBtn" class="pm-btn pm-btn-ghost w-100 mt-1"
                                style="border:1.5px dashed var(--pm-gray-300);justify-content:center;">
                            <i class="fas fa-plus"></i> Add option
                        </button>
                    </div>

                    {{-- Expires At --}}
                    <div class="mb-1">
                        <label class="pm-label" for="poll-expires">
                            Expires at
                            <span style="font-size:.8rem;font-weight:400;color:var(--pm-gray-400);">(optional — default 7 days)</span>
                        </label>
                        <input type="datetime-local" id="poll-expires" name="expires_at" class="pm-input">
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="pm-btn pm-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="createPollForm" id="createPollSubmit" class="pm-btn pm-btn-primary">
                    <i class="fas fa-paper-plane me-2"></i>Publish Poll
                </button>
            </div>

        </div>
    </div>
</div>
