<!DOCTYPE html>
<html>
<head>
    <title>HTML Content Extractor</title>
</head>
<body>
    <div id="output"></div>

    <?php
        // Function to extract content from specified HTML tags and preserve structure
        function extractAndPreserveStructure($inputHtml, $tagNames) {
            $doc = new DOMDocument();
            $doc->loadHTML($inputHtml);

            $extractedContent = [];

            foreach ($tagNames as $tagName) {
                $xpath = new DOMXPath($doc);
                $elements = $xpath->query("//" . $tagName);

                foreach ($elements as $element) {
                    // Create a new document for each element to preserve its structure
                    $elementDoc = new DOMDocument();
                    $elementDoc->appendChild($elementDoc->importNode($element, true));
                    $extractedContent[] = $elementDoc->saveHTML();
                }
            }

            return implode("\n", $extractedContent);
        }

        // Example usage: Specify the tag names to extract
        $inputHtml = '<p><strong>digimag</strong></p>
        <ol>
        <li>something 1</li>
        <li>something 2</li>
        <li>something 3</li>
        </ol>
        <p><em>edumag</em></p>
        <ul>
        <li>abc</li>
        <li>def</li>
        <li>ghi</li>
        </ul>';
        $extractedHtml = extractAndPreserveStructure($inputHtml, ['strong', 'ol', 'em', 'ul']);

        // Display the extracted content
        echo $extractedHtml;
    ?>

</body>
</html>
