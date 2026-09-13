<x-layout :title="$title.' · ITPgrup'">
    <div class="mx-auto max-w-prose px-6 py-14">
        <h1 class="text-3xl">{{ $title }}</h1>

        <div class="prose mt-6 space-y-4 text-sm leading-relaxed text-ink-soft">
            @if($section === 'privacy')
                <p>Această pagină descrie modul în care ITPgrup colectează, folosește și protejează datele cu caracter personal ale clienților săi, în conformitate cu Regulamentul (UE) 2016/679 (GDPR).</p>
                <p>Datele colectate prin formularele de pe acest site (nume, telefon, email, date despre vehicul) sunt folosite exclusiv pentru gestionarea programărilor, emiterea documentelor de inspecție și comunicarea legată de serviciile solicitate.</p>
                <p><em>Text generic — recomandăm revizuirea de către un consultant juridic înainte de publicare, pentru a reflecta exact practicile companiei.</em></p>
            @elseif($section === 'cookies')
                <p>Acest site folosește cookie-uri strict necesare pentru funcționare și, opțional, cookie-uri de analiză a traficului. Poți controla sau dezactiva cookie-urile din setările browserului tău.</p>
                <p><em>Text generic — recomandăm revizuirea de către un consultant juridic înainte de publicare.</em></p>
            @else
                <p>Utilizarea acestui site și a serviciilor de programare online implică acceptarea termenilor de mai jos: informațiile furnizate la programare trebuie să fie corecte, iar orarul afișat per stație este orientativ și poate suferi modificări.</p>
                <p><em>Text generic — recomandăm revizuirea de către un consultant juridic înainte de publicare.</em></p>
            @endif
        </div>
    </div>
</x-layout>
