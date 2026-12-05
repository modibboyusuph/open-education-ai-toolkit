
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Smalot\PdfParser\Parser;

if ($argc < 2) {
    fwrite(STDERR, "Usage: php extract.php path/to/document.pdf\n");
    exit(1);
}

$pdfPath = $argv[1];

if (!is_file($pdfPath) || !is_readable($pdfPath)) {
    fwrite(STDERR, "Error: PDF file does not exist or cannot be read.\n");
    exit(1);
}

if (strtolower(pathinfo($pdfPath, PATHINFO_EXTENSION)) !== 'pdf') {
    fwrite(STDERR, "Error: Please provide a PDF file.\n");
    exit(1);
}

try {
    $parser = new Parser();
    $document = $parser->parseFile($pdfPath);
    $pages = $document->getPages();

    if (empty($pages)) {
        fwrite(STDERR, "No pages were found in the PDF.\n");
        exit(1);
    }

    foreach ($pages as $index => $page) {
        $pageNumber = $index + 1;
        $text = trim($page->getText());

        echo "\n========== PAGE {$pageNumber} ==========\n\n";

        if ($text === '') {
            echo "[No extractable text found on this page]\n";
            continue;
        }

        echo $text . "\n";
    }

    fwrite(STDERR, "\nSuccessfully processed " . count($pages) . " pages.\n");

} catch (Throwable $exception) {
    fwrite(STDERR, "PDF extraction failed: " . $exception->getMessage() . "\n");
    exit(1);
}
