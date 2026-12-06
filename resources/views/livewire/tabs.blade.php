<div class="bg-white p-4 rounded-lg shadow">
    <ul class="flex border-b">
        <li wire:click="switchTab('google')"
            class="px-4 py-2 cursor-pointer {{ $activeTab === 'google' ? 'border-b-2 border-blue-500' : '' }}">
            Google Review
        </li>
        {{-- <li wire:click="switchTab('instagram')"
            class="px-4 py-2 cursor-pointer {{ $activeTab === 'instagram' ? 'border-b-2 border-blue-500' : '' }}">
            Instagram
        </li> --}}
        <li wire:click="switchTab('facebook')"
            class="px-4 py-2 cursor-pointer {{ $activeTab === 'facebook' ? 'border-b-2 border-blue-500' : '' }}">
            Facebook
        </li>
    </ul>

    <div class="p-4">
        @if ($activeTab === 'google')
            <button class="btn-primary" wire:click="initiateGoogleOAuth"><i class="fas fa-plus"></i> Add
                Google Business
                connection</button>

            <div class="flex alert-warning mb-4 rounded p-3 font-semibold mt-2">
                <div>
                    <i class="fas fa-triangle-exclamation mr-2"></i> When you add Google Connection, please make sure to
                    tick :
                    See, edit, create and delete your Google business listings.
                </div>
            </div>

            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Google ID</th>
                        <th>Expired</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($connectedGoogleBusinessAccounts as $token)
                        <tr>
                            <td>{{ $token->name }}</td>
                            <td>{{ $token->email }}</td>
                            <td>{{ $token->google_account_id }}</td>
                            <td>{{ $token->isExpired() ? 'Yes' : 'No' }}</td>
                            <td>
                                @if ($token->isExpired())
                                    <a href="{{ route('google.oauth') }}" class="btn btn-primary">Relogin</a>
                                @endif
                                <button class="btn btn-danger" wire:click="deleteGooglePlace('{{ $token->id }}')"
                                    data-toggle="modal" data-target="#confirmationModal">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Modal -->
            <div wire:ignore.self class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
                aria-labelledby="confirmationModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationModalLabel">Delete Confirm</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true close-btn">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure want to delete?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary close-btn"
                                data-dismiss="modal">Close</button>
                            <button type="button" wire:click.prevent="delete()" class="btn btn-danger close-modal"
                                data-dismiss="modal">Yes, Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($activeTab === 'facebook')
            <!-- Add connection button for Facebook/Instagram -->
            <button class="btn-facebook rounded p-3 flex" wire:click="initiateFacebookOAuth"><span>Facebook</span><span class="pl-2">Login with
                    Facebook</span></button>

            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Facebook ID</th>
                        {{-- <th>Expired</th> --}}
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($connectedFacebookAccounts as $token)
                        <tr>
                            <td>{{ $token->name }}</td>
                            <td>{{ $token->email }}</td>
                            <td>{{ $token->facebook_account_id }}</td>
                            {{-- <td>{{ $token->isExpired() ? 'Yes' : 'No' }}</td> --}}
                            <td>
                                <button class="btn btn-danger"
                                    wire:click="deleteFacebookAccount('{{ $token->id }}')" data-toggle="modal">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
