<?php
// Da millesimi di secondo a minuti: 62110 diventa 1:02.11
function formattaTempo(int $ms): string {
    return sprintf('%d:%02d.%02d', intdiv($ms, 60000), intdiv($ms % 60000, 1000), intdiv($ms % 1000, 10));
}

// Data del database (2027-01-03) nel formato italiano, dentro il tag time
function formattaData(string $data): string {
    return '<time datetime="' . $data . '">' . date('d/m/Y', strtotime($data)) . '</time>';
}

// Link alle pagine di un elenco, stringa vuota se la pagina è una sola
// $parametri sono i valori da tenere nell'indirizzo, $nome è quello che contiene il numero di pagina
function paginazione(array $parametri, string $nome, int $totalePagine, string $ancora): string {
    if ($totalePagine <= 1) {
        return '';
    }

    $pagina = $parametri[$nome];
    $voci = '';

    for ($i = 1; $i <= $totalePagine; $i++) {
        $parametri[$nome] = $i;
        $indirizzo = htmlspecialchars('?' . http_build_query($parametri) . '#' . $ancora, ENT_QUOTES, 'UTF-8');
        $voci .= $i === $pagina
            ? '<li><span class="paginaCorrente">' . $i . '</span></li>'
            : '<li><a href="' . $indirizzo . '">' . $i . '</a></li>';
    }

    return '<nav class="paginazione"><p>Pagina ' . $pagina . ' di ' . $totalePagine . '</p><ul>' . $voci . '</ul></nav>';
}
