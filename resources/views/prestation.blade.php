<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Prestattion</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
</head>

<body>

    <div style="width: 95%; text-align: center; margin: 0 auto; overflow: hidden;">
        <div class="entete-conteneur">
            <img src="{{ asset('logo.png') }}" alt="Logo de l'entreprise">
            <h2 class="candara gras">COMPAGNIE SUCRIERE SA / KWILU-NGONGO</h2>
        </div>

        <h1 class="texte_centrer TimesNew gras">PRESTATION DU 21/10/2025 AU {{ $employe->date_fin_contrat }}</h1>
        <h1 class="texte_centrer TimesNew gras"> {{ $employe->matricule }} {{ $employe->nom }} [{{$employe->grade}}/ {{ $employe->date_engagement }} AU {{ $employe->date_fin_contrat }}] {{$employe->type_fin_contrat}}</h1>
        <br>
        <hr>
        <table class="tableauAvecBordure reduire_colonne_table">
            <thead>
                <tr>
                    @forelse ($employe->pointages as $pointage)
                        <th class="bordureComplet vertical-text">{{ \Carbon\Carbon::parse($pointage->date_pointage)->format('d / m') }}</th>
                    @empty
                        {{ 'aucun  pointage' }}
                    @endforelse
                </tr>
            </thead>
            <tbody>
                <tr>
                    @forelse ($employe->pointages as $pointage)                        
                         <td class="bordureComplet texte_centrer">{{ $pointage->code_pointage }}</td>
                    @empty
                        {{ 'aucun  pointage' }}
                    @endforelse
                </tr>
            </tbody>
        </table>
        <br><br>
        <table class="tableSansBordure">
            @for ($i = 1; $i < 5; $i++)
                <tr class="bordureBas">
                    <td class="bordureBas colonne-20">INDEMNITE DE LOGEMENT</td>
                    <td class="bordureBas colonne-80">informations </td>
                </tr>
            @endfor
        </table>
    </div>
    <script src="{{ asset('script.js') }}"></script>
</body>

</html>
