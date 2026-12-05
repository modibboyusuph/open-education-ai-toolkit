# PHP Educational PDF Text Extractor

A simple PHP example demonstrating how to extract text from educational PDF documents using the Smalot PDF Parser library.

## Requirements

- PHP 8.1 or later
- Composer
- A text-based PDF document

## Installation

Navigate to this directory:

```bash
cd examples/php-document-extraction
```

Install the dependencies:

```bash
composer install
```

## Usage

Run the extraction script:

```bash
php extract.php path/to/textbook.pdf
```

For example:

```bash
php extract.php samples/biology-textbook.pdf
```

The script extracts text page by page and displays the page number alongside the extracted content.

## Example Output

```text
========== PAGE 1 ==========

Introduction to Biology

Biology is the scientific study of life.

========== PAGE 2 ==========

Characteristics of Living Organisms

Living organisms require energy to survive.
```

The output above is illustrative.

## Limitations

This example extracts text that is already available inside a PDF.

It does not perform OCR on scanned documents or images.

Other limitations include:

- Complex PDF layouts may not be extracted perfectly.
- Tables and mathematical expressions may lose their original formatting.
- Some PDFs may contain restricted or encrypted content.
- Extracted text should be reviewed before being used for educational question generation.

## Next Improvements

Possible future improvements include:

- Export extracted content to JSON.
- Preserve document metadata.
- Extract individual pages into separate files.
- Add OCR support for scanned PDFs.
- Prepare extracted content for semantic search.

## License

This example is intended to use the MIT License. See the repository's applicable software licensing information.
