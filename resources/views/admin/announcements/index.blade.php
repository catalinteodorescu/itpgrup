<x-admin-layout title="Anunțuri">

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-display font-medium">Anunțuri</h1>
        <a href="{{ route('admin.announcements.create') }}" class="btn-primary">+ Anunț nou</a>
    </div>

    <div class="record overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-line bg-paper text-left text-xs text-ink-soft">
                    <th class="px-4 py-3 font-medium">Titlu</th>
                    <th class="px-4 py-3 font-medium">Tip</th>
                    <th class="px-4 py-3 font-medium">Perioadă</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    @php $status = $announcement->status(); @endphp
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 font-medium text-ink">{{ $announcement->title }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ \App\Models\Announcement::typeLabel($announcement->type) }}</td>
                        <td class="px-4 py-3 text-ink-soft">{{ $announcement->starts_at->format('d M Y') }} – {{ $announcement->ends_at?->format('d M Y') ?? 'fără final' }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ match($status) {
                                'activ' => 'badge-confirmed',
                                'programat' => 'badge-pending',
                                default => 'badge-completed',
                            } }}">{{ \App\Models\Announcement::statusLabel($status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                @if($status === 'activ')
                                    <form method="POST" action="{{ route('admin.announcements.end-now', $announcement) }}"
                                          onsubmit="return confirm('Termini acum acest anunț? Rămâne în istoric, marcat ca expirat.')">
                                        @csrf
                                        <button type="submit" class="text-ink-soft hover:text-brick">Termină acum</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-brand-600 hover:underline">Editează</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                      onsubmit="return confirm('Ștergi definitiv acest anunț? Nu mai poate fi recuperat - dispare și din istoric. Dacă vrei doar să nu mai fie afișat, folosește „Termină acum” în loc de asta.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-brick hover:underline">Șterge definitiv</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-ink-soft">Niciun anunț încă.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-admin-layout>
