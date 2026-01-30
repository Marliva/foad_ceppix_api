<?php
class ArtController
{
    public static function previewArt(\Twig\Environment $twig)
    {
        // Recherche utilisateur en POST
        $search = $_POST['q'] ?? "sky";

        $url = "https://api.artic.edu/api/v1/artworks/search?q="
            . urlencode($search) .
            "&fields=id,title,image_id,artist_title,date_display&limit=12";

        // L'API empêche d'utiliser le file_get_contents (renvoie un 403), donc j'ai cherché une alternative
        $options = [
            "http" => [
                "header" => "User-Agent: Mozilla/5.0\r\n"
            ]
        ];

        $context = stream_context_create($options);

        // Appel de l'API
        $result = @file_get_contents($url, false, $context);

        // Si on veut mettre l'API en pause pour une maintenance ou autre, on modifie l'url de l'API et on obtient l'erreur ci-dessous
        if ($result === false) {
            return $twig->render("previewArt.html.twig", [
                "error" => "L’API est actuellement indisponible.",
                "artworks" => [],
                "search" => $search
            ]);
        }

        $response = json_decode($result, true);

        $artworks = $response['data'];

        foreach ($artworks as $key => $art) {

            // Image
            if (!empty($art['image_id'])) {
                $artworks[$key]['image_url'] =
                    "https://www.artic.edu/iiif/2/" .
                    $art['image_id'] .
                    "/full/843,/0/default.jpg";
            } else {
                $artworks[$key]['image_url'] =
                    "./public/assets/posters/default_art.webp";
            }

            // Valeurs par défaut
            $artworks[$key]['artist_title'] =
                $art['artist_title'] ?? "Inconnu";

            $artworks[$key]['date_display'] =
                $art['date_display'] ?? "Date inconnue";

            // Une petite image par défaut qui devrait te plaire (tape Vinci dans la barre de recherche)
            $artworks[$key]['image_id'] = 
                $art['image_id'] ?? "./public/assets/posters/default_art.webp";
        }

        return $twig->render("previewArt.html.twig", [
            "artworks" => $artworks,
            "search" => $search,
            "error" => null
        ]);
    }
}
