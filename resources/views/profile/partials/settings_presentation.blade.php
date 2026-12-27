<div class="wrapper">
    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Hintergrund</h2>
        <div class="divider"></div>
    </div>

    {{-- Background-Container --}}
    <div id="div-Background" class="relative w-full h-48 overflow-hidden rounded-lg bg-gray-900">
        <img id="currentBackground"
             src="{{ $user->profile?->getBackgroundUrl() ?? asset('user_data/defaults/default-background.webp') }}"
             alt="Hintergrundbild"
             class="absolute top-0 left-0 w-full h-full object-cover cursor-move">
        <input type="hidden" name="cropped_background" id="cropped_background">
    </div>

    {{-- Upload --}}
    <div class="mt-6">
        <input type="file" name="background" id="backgroundUpload" accept="image/*" class="border p-2 rounded w-full">
    </div>

    {{-- Speichern (Übernehmen) --}}
    <div id="saveBackgroundContainer" class="mt-4">
        <button id="saveBackgroundBtn" type="button" class="px-4 py-2 bg-blue-500 text-white rounded">
            Background übernehmen
        </button>
    </div>

    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Archiv</h2>
        <div class="divider"></div>
    </div>

    {{-- Archiv --}}
    <div id="background-archive">
        @forelse($backgroundFiles as $filename)
            @php $fileId = 'bg-' . md5($filename); @endphp
            <div id="{{ $fileId }}" class="archive-item-wrapper">
                <img src="{{ route('media.history', ['userId' => $user->id, 'type' => 'background', 'filename' => $filename]) }}"
                     class="archive-img-bg">

                <div class="archive-controls">
                    {{-- Restore Button --}}
                    <button type="button"
                            class="ctrl-btn restore"
                            onclick="window.markForRestore('background', '{{ $filename }}', '{{ $fileId }}')">
                        <img class="archiveIcon" src="{{ asset('images/icon/tick.svg') }}" alt="use Background">
                    </button>

                    {{-- Delete Button --}}
                    <button type="button"
                            class="ctrl-btn delete"
                            onclick="window.markForDeletion('background', '{{ $filename }}', '{{ $fileId }}')">
                        <img class="archiveIcon" src="{{ asset('images/icon/trash.svg') }}" alt="delete background">
                    </button>
                </div>

                {{-- Status Badges für die visuelle Markierung (CSS) --}}
                <div class="status-badge restore-badge"></div>
                <div class="status-badge delete-badge"></div>
            </div>
        @empty
            <span class="no-image-hint">Keine alten Hintergründe vorhanden.</span>
        @endforelse
    </div>

    {{-- Versteckte Inputs für den Formular-Submit --}}
    <input type="hidden" name="restore_background" id="input-restore-background">
    <input type="hidden" name="delete_backgrounds" id="input-delete-backgrounds">

    <div class="divider-con">
        <div class="divider"></div>
        <h2 class="divider-h2">Allgemein</h2>
        <div class="divider"></div>
    </div>

    <div>
        <div class="div-general">
            <b>Darkmode</b>
            <label class="switch">
                <input type="checkbox" id="darkModeToggle" {{ ($user->profile?->darkmode ?? false) ? 'checked' : ''}}>
                <span class="slider"></span>
            </label>
        </div>
        <div class="div-general">
            <b>Schriftart</b>
            <div class="font-dropdown">
                <div class="selected" id="selected-font">{{ ($user->profile?->font_family) }}</div>
                <div class="options" id="font-options"></div>
            </div>
            <input type="hidden" name="dark_mode" id="input-dark-mode" value="{{ ($user->profile?->darkmode ?? false) ? '1' : '0' }}">
            <input type="hidden" name="font_family" id="input-font-family" value="{{ $user->profile->font ?? 'Standard' }}">
        </div>
    </div>
</div>
