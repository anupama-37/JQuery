<?php
$xmlString=<<<XML
<books>
    
        <title>Harry Potter</title>
        <author>J K Rowling</author>
    
</books>
XML;


$xml=simplexml_load_string($xmlString);
echo $xml->title;
?>


