<?php

namespace App\Http\Livewire;

use LivewireUI\Modal\ModalComponent;
use App\Models\GooglePlace;
use App\Services\GooglePlacesService;

class AddGooglePlaceModal extends ModalComponent
{
    public $googlePlaceId = '';

    public function render()
    {
        return view('livewire.add-google-place-modal');
    }

    public function closeGoogleModal()
    {
        $this->closeModal();
    }

    public function connectGooglePlace()
    {
        // Step 1: Check if the Google Place ID already exists in the database
        $existingPlace = GooglePlace::where('place_id', $this->googlePlaceId)->first();

        if ($existingPlace) {
            // Show an error message to the user indicating that the place is already connected
            $this->addError('googlePlaceId', 'This Google Place ID is already connected.');
            return;
        }

        // Step 2: Check if the Google Place ID is valid and exists on Google's servers
        // You should implement the logic to check if the Google Place ID is valid

        // Validate the Google Place ID and get the name
        $validationResult = GooglePlacesService::isValidGooglePlaceId($this->googlePlaceId);

        if ($validationResult['valid']) {
            // Place ID is valid, save the details to the database
            $googlePlace = new GooglePlace();
            $googlePlace->place_id = $this->googlePlaceId;
            $googlePlace->name = $validationResult['name'];
            $googlePlace->date_connected = now();
            $googlePlace->is_active = true;
            $googlePlace->save();

            // Emit an event to close the modal
            $this->emit('updatedData');
            $this->closeModal();
            $this->dispatchBrowserEvent(
                'showToast',
                ['type' => 'success',  'message' => 'Google Place Connected Successfully!']
            );
        } else {
            // Invalid Place ID, show error to the user
            // Handle error response
            $this->addError('googlePlaceId', 'This Google Place ID does not exist.');
            return;
        }
    }
}
