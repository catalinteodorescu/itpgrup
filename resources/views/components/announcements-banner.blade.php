@php $activeAnnouncements = \App\Models\Announcement::activeNow()->orderBy('starts_at')->get(); @endphp

@if($activeAnnouncements->isNotEmpty())
    <div>
        @foreach($activeAnnouncements as $announcement)
            <div class="{{ $announcement->bannerClasses() }} px-6 py-2.5">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center text-sm">
                    <span class="font-display font-medium">{{ $announcement->title }}</span>
                    @if($announcement->body)
                        <span class="opacity-90">{{ $announcement->body }}</span>
                    @endif
                    @if($announcement->link_url)
                        <a href="{{ $announcement->link_url }}" class="font-medium underline underline-offset-2 hover:opacity-80">
                            {{ $announcement->link_text ?: 'Vezi detalii' }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
