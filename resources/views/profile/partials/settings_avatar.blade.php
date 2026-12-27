<div class="wrapper">
    {{-- Sektion: Aktueller Avatar --}}
    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Avatar</h2>
        <div class="divider"></div>
    </div>

    <div id="div-Avatar">
        <img id="currentAvatar"
             src="{{ $user->profile?->getAvatarUrl() ?? asset('user_data/defaults/default-avatar.webp') }}"
             alt="Profilbild"
             class="absolute top-0 left-0 w-full h-full object-cover cursor-move">

        <div id="avatarEditor" class="hidden absolute inset-0 bg-white z-20">
            <img id="avatarPreview" src="" style="max-width: 100%; display: block;">
        </div>
    </div>

    {{-- Upload --}}
    <div id="upload-avatar" class="mt-6">
        <input type="file" id="avatarUpload" name="avatar" accept="image/*" class="border p-2 rounded w-full">
    </div>

    {{-- Speichern (Übernehmen) --}}
    <div id="saveAvatarContainer" class="mt-4">
        <button type="button" id="saveAvatarBtn" class="px-4 py-2 bg-blue-500 text-white rounded">
            Avatar übernehmen
        </button>
    </div>

    {{-- Sektion: Archiv --}}
    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Archiv</h2>
        <div class="divider"></div>
    </div>

    <div id="avatar-archive">
        @foreach($avatarFiles as $filename)
            @php $fileId = 'av-' . md5($filename); @endphp

            <div id="{{ $fileId }}" class="archive-item-wrapper">
                <img src="{{ route('media.history', ['userId' => $user->id, 'type' => 'avatar', 'filename' => $filename]) }}"
                     class="archive-img">

                <div class="archive-controls">
                    {{-- Button zum Wiederherstellen --}}
                    <button type="button"
                            class="ctrl-btn restore"
                            onclick="markForRestore('avatar', '{{ $filename }}', '{{ $fileId }}')">
                        <img class="archiveIcon" src="{{ asset('images/icon/tick.svg') }}" alt="use Avatar">
                    </button>

                    {{-- Button zum Löschen --}}
                    <button type="button"
                            class="ctrl-btn delete"
                            onclick="markForDeletion('avatar', '{{ $filename }}', '{{ $fileId }}')">
                        <img class="archiveIcon" src="{{ asset('images/icon/trash.svg') }}" alt="delete Avatar">
                    </button>
                </div>

                {{-- Status Badges --}}
                <div class="status-badge restore-badge"></div>
                <div class="status-badge delete-badge"></div>
            </div>
        @endforeach

        @if(empty($avatarFiles))
            <span class="no-image-hint">Noch kein Profilbild im Archiv</span>
        @endif
    </div>

    {{-- Versteckte Inputs für das Formular-Submit --}}
    <input type="hidden" name="restore_avatar" id="input-restore-avatar">
    <input type="hidden" name="delete_avatars" id="input-delete-avatars">
</div>
