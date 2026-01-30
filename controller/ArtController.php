<?php
class ArtController
{
    public static function previewArt(\Twig\Environment $twig)
    {
        $url = "https://api.artic.edu/api/v1/artworks/search?q=rossetti&fields=id,title,image_id,artist_title,date_display&limit=8";

        // L'API empêche d'utiliser le file_get_contents (renvoie un 403), donc j'ai cherché une alternative
        $options = [
            "http" => [
                "header" => "User-Agent: Mozilla/5.0\r\n"
            ]
        ];

        $context = stream_context_create($options);

        $response = json_decode(
            file_get_contents($url, false, $context),
            true
        );

        // echo "<pre>";
        // print_r($response);
        // exit;


        $artworks = $response['data'];

        foreach ($artworks as $key => $art) {

            // Image
            if (empty($art['image_id'])) {
                $artworks[$key]['image_url'] = "./public/assets/posters/default_art.webp";
            } else {
                $artworks[$key]['image_url'] =
                    "https://www.artic.edu/iiif/2/" .
                    $art['image_id'] .
                    "/full/843,/0/default.jpg";
            }

            // Artiste
            if (empty($art['artist_title'])) {
                $artworks[$key]['artist_title'] = "Inconnu";
            }

            // Date
            if (empty($art['date_display'])) {
                $artworks[$key]['date_display'] = "Date inconnue";
            }
        }


        return $twig->render("previewArt.html.twig", [
            "artworks" => $artworks
        ]);
    }
}
