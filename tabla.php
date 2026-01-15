<?php
$url = 'https://www.cens.com.co/inicio/gestiona-tu-pqr/publicacion-de-citaciones-y-avisos';

$context = stream_context_create([
    "http" => [
        "header" => "User-Agent: Mozilla/5.0"
    ]
]);

$html = file_get_contents($url, false, $context);

if (!$html) {
    echo "No se pudo cargar el contenido.";
    exit;
}

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML($html);

$xpath = new DOMXPath($dom);
$tablaNode = $xpath->query('//table')->item(0);

if ($tablaNode instanceof DOMElement) {
    $tablaNode->setAttribute('class', 'tabla-cens-estilo text-[10px]');

    foreach ($tablaNode->getElementsByTagName('th') as $th) {
        $th->setAttribute('class', 'text-[10px]');
    }

    foreach ($tablaNode->getElementsByTagName('td') as $td) {
        $td->setAttribute('class', 'text-[10px]');
    }

    foreach ($tablaNode->getElementsByTagName('a') as $a) {
        $href = $a->getAttribute('href');
        $a->setAttribute('class', 'modal-link text-[10px] text-blue-500 underline');
        $a->removeAttribute('target');

        // Detectar si es PDF y envolver en visor de Google Docs
        if (str_ends_with(strtolower($href), '.pdf')) {
            $fullUrl = strpos($href, 'http') === 0 ? $href : 'https://www.cens.com.co' . $href;
            $googleViewer = 'https://docs.google.com/gview?embedded=true&url=' . urlencode($fullUrl);
            $a->setAttribute('href', $googleViewer);
        }
    }

    echo $dom->saveHTML($tablaNode);
} else {
    echo "No se encontró la tabla.";
}
?>
