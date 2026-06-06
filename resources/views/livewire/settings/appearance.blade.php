<x-layouts.settings>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Appearance Settings</h5>
            <p class="text-muted">Customize the look and feel of your application.</p>

            <form class="mt-4" wire:submit.prevent="saveAppearance">
                @if($saved)
                    <div class="alert alert-success">Appearance settings saved successfully.</div>
                @endif

                <div class="mb-3">
                    <label class="form-label d-block">Theme</label>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Theme selection">
                        <input type="radio" class="btn-check" name="theme" id="light" value="light"
                            wire:model.defer="theme">
                        <label class="btn btn-outline-primary" for="light">
                            <i class="bi bi-sun me-2"></i>Light
                        </label>

                        <input type="radio" class="btn-check" name="theme" id="dark" value="dark"
                            wire:model.defer="theme">
                        <label class="btn btn-outline-primary" for="dark">
                            <i class="bi bi-moon me-2"></i>Dark
                        </label>

                        <input type="radio" class="btn-check" name="theme" id="system" value="system"
                            wire:model.defer="theme">
                        <label class="btn btn-outline-primary" for="system">
                            <i class="bi bi-circle-half me-2"></i>System
                        </label>
                    </div>
                    @error('theme')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 text-muted small">
                    System mode follows the browser color scheme preference.
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</x-layouts.settings>