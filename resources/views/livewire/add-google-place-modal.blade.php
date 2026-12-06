<div id="googlePlaceModal" class="p-8">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="googlePlaceModalLabel">Add Google Place Connection</h5>
                {{-- <button type="button" class="btn-secondary" data-bs-dismiss="modal" aria-label="Close"></button> --}}
            </div>
            <div class="modal-body">
                @csrf
                <input wire:model="googlePlaceId" type="text" class="form-control" placeholder="Enter Google Place ID">
                @error('googlePlaceId')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="modal-footer p-2">
                <button type="button" class="btn-secondary mr-2" data-bs-dismiss="modal"
                    wire:click="closeGoogleModal">Cancel</button>
                <!-- Connect Google Place button -->
                <button type="button" class="btn-primary" wire:click="connectGooglePlace">Save</button>
            </div>
        </div>
    </div>
</div>
