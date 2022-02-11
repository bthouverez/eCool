@php

@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Classe Marion Bêche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    @livewireStyles
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" type="text/css" href="/css/mystero.css">
    <script src="{{ mix('js/app.js') }}" defer></script>
    <style>
        body {
            width: 700px;
            margin: auto;
        }

        a {
            display: inline-block;
            /*border: 2px solid grey;*/
        }

        .pdfr {
            width: 150px;
            fill: #222222;
        }
        .pdfr:hover {
            fill: #444444;
        }

        .cpdfr {
            width: 150px;
            fill: #006400;
        }
        .cpdfr:hover {
            fill: #339733;
        }

        h2 {
            margin-top: 50px;
            font-weight: bold;
        }

        .docs {
            display: flex;
        }

        .docs div {
            margin-left: 25px;
            text-align: center;
        }

        .info_message {
            padding : 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<h1>Classe de Madame Bêche</h1>
<section>
    <p><strong>Chers parents bonjour,</strong></p>
    <p>Cette page est dédiée au travail en distanciel pour votre enfant positif au COVID19 ou cas contact.</p>
    <p>Chaque jour, vous trouverez le travail à réaliser à distance par votre enfant. La correction apparaîtra à
        {{ $heurecorrection->format('H\hi') }} (vous devrez recharger la page).
    </p>
</section>
<hr>
    @if(count($documents) == 0)
        <p><strong>Aucun travail n'est encore enregistré, il apparaîtra ici dès demain.</strong></p>
    @else
    @foreach($documents as $date => $docs)
        <h2>{{ $date }}</h2>
        @if(isset($info_messages[$date]))
            <p class="info_message">{{ $info_messages[$date] }}</p>
        @endif
        <div class="docs">
            @foreach($docs as $doc)
                <?php
                $corr = $doc['titre'][0] == 'C';
                ?>
                <div>
                    <a href="{{ $doc['lien'] }}">
                        <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="file-pdf" class="{{ $corr ? "cpdfr" : "pdfr" }} svg-inline--fa fa-file-pdf fa-w-12" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path  d="M369.9 97.9L286 14C277 5 264.8-.1 252.1-.1H48C21.5 0 0 21.5 0 48v416c0 26.5 21.5 48 48 48h288c26.5 0 48-21.5 48-48V131.9c0-12.7-5.1-25-14.1-34zM332.1 128H256V51.9l76.1 76.1zM48 464V48h160v104c0 13.3 10.7 24 24 24h104v288H48zm250.2-143.7c-12.2-12-47-8.7-64.4-6.5-17.2-10.5-28.7-25-36.8-46.3 3.9-16.1 10.1-40.6 5.4-56-4.2-26.2-37.8-23.6-42.6-5.9-4.4 16.1-.4 38.5 7 67.1-10 23.9-24.9 56-35.4 74.4-20 10.3-47 26.2-51 46.2-3.3 15.8 26 55.2 76.1-31.2 22.4-7.4 46.8-16.5 68.4-20.1 18.9 10.2 41 17 55.8 17 25.5 0 28-28.2 17.5-38.7zm-198.1 77.8c5.1-13.7 24.5-29.5 30.4-35-19 30.3-30.4 35.7-30.4 35zm81.6-190.6c7.4 0 6.7 32.1 1.8 40.8-4.4-13.9-4.3-40.8-1.8-40.8zm-24.4 136.6c9.7-16.9 18-37 24.7-54.7 8.3 15.1 18.9 27.2 30.1 35.5-20.8 4.3-38.9 13.1-54.8 19.2zm131.6-5s-5 6-37.3-7.8c35.1-2.6 40.9 5.4 37.3 7.8z"></path></svg>
                    </a>
                    <p>{{ $doc['titre'] }}</p>
                </div>
            @endforeach
        </div><div>
            @if($date == 'Mercredi 26 janvier 2022')
                <div style="display: flex; flex-wrap: wrap">
                    <div></div>
                    <figure>
                        <figcaption>Fayolle - Dessine-moi un mouton</figcaption>
                        <audio
                            controls
                            src="/music/01_Fayolle_-_Dessine-moi_un_mouton.mp3">
                            Your browser does not support the
                            <code>audio</code> element.
                        </audio>
                    </figure>
                    </div>
                    <div>
                    <figure>
                        <figcaption>Fayolle - Une fleur unique au monde</figcaption>
                        <audio
                            controls
                            src="/music/02_Fayolle_-_Une_fleur_unique_au_monde.mp3">
                            Your browser does not support the
                            <code>audio</code> element.
                        </audio>
                    </figure>
                    </div>
                    <div>
                    <figure>
                        <figcaption>Fayolle - On ne voit bien qu'avec le coeur</figcaption>
                        <audio
                            controls
                            src="/music/09_Fayolle_-_On_ne_voit_bien_qu_avec_le_coeur.mp3">
                            Your browser does not support the
                            <code>audio</code> element.
                        </audio>
                    </figure>
                    </div>
                </div>

                @endif
        </div>
    @endforeach
    @endif


@livewireScripts
</body>
</html>



