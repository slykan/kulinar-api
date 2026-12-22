@extends('site.layout', ['title' => 'Uvjeti korištenja', 'description' => 'Uvjeti korištenja Kulinar.app: pravila za objavu recepata, prijava neprimjerenog sadržaja i blokiranje korisnika.', 'narrow' => true])

@section('content')
    <span class="eyebrow">Pravila</span>
    <h1 class="title">Uvjeti korištenja</h1>
    <div class="prose" style="margin-top:26px;">
        <p>Kulinar.app (web i aplikacija) je besplatna zbirka recepata, kalkulatora i popisa za kupnju. Vodi ga On-Click, Ilirska 27, 31000 Osijek. Registracijom ili prijavom (e-mailom, Googleom ili Appleom) prihvaćaš ove uvjete.</p>

        <h2>Recepti koje objavljuješ</h2>
        <ul>
            <li>Objavljeni recepti su javni, s tvojim imenom. Odgovoran si za ono što objaviš.</li>
            <li>Objavljuj samo svoje recepte i slike, ili one za koje imaš dopuštenje.</li>
            <li>Recept mora biti stvarni recept: sastojci i priprema hrane ili pića.</li>
        </ul>

        <h2>Nema tolerancije za neprimjeren sadržaj</h2>
        <p>Zabranjen je sadržaj koji je uvredljiv, mrzilački, prijeteći, nasilan, seksualno eksplicitan, diskriminirajući, nezakonit ili opasan po zdravlje (npr. upute za nejestive ili otrovne tvari), kao i reklame, spam i uznemiravanje drugih korisnika. Takav sadržaj uklanjamo, a račun koji ga objavljuje gasimo, bez upozorenja.</p>

        <h2>Prijava sadržaja i blokiranje</h2>
        <ul>
            <li>Na dnu svakog recepta je <strong>⚑ Prijavi neprimjeren recept</strong>. Prijave pregledavamo u roku od 24 sata. Recept koji prijavi više korisnika odmah se sakrije dok ga ne pregledamo.</li>
            <li>Prijavljeni korisnik može <strong>blokirati kuhara</strong>: njegovi recepti mu se više ne prikazuju. Popis blokiranih i odblokiranje su u Moj Kulinar → Profil.</li>
            <li>Sadržaj možeš prijaviti i mailom na <a href="mailto:kontakt@kulinar.app">kontakt@kulinar.app</a>.</li>
        </ul>

        <h2>Brisanje računa</h2>
        <p>Račun i sve svoje recepte možeš trajno obrisati sam u Moj Kulinar → Profil → Obriši račun, na webu ili u aplikaciji.</p>

        <h2>Ostalo</h2>
        <p>Recepti, nutritivne vrijednosti i kalkulatori su informativni; za alergije i posebne prehrambene potrebe provjeri sastojke sam. Uvjete možemo promijeniti, a važne promjene objavit ćemo na ovoj stranici. O osobnim podacima piše u <a href="{{ route('privatnost') }}">pravilima privatnosti</a>.</p>
    </div>
@endsection
