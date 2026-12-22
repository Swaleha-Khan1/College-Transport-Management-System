<?php
// Builds xml/routes.xml from the database, checks it against routes.dtd,
// then shows it as an HTML timetable by applying routes.xsl on the server.
require "../db.php";
date_default_timezone_set("Asia/Kolkata");

// Any logged-in user may view the timetable
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

// Small helper: creates <name>text</name> safely (special characters escaped)
function makeElement($doc, $name, $text) {
    $el = $doc->createElement($name);
    $el->appendChild($doc->createTextNode($text));
    return $el;
}

$result = $conn->query(
    "SELECT r.id, r.route_name, r.stops, r.fare, b.bus_no, d.name AS driver_name
     FROM routes r
     LEFT JOIN buses b   ON r.bus_id = b.id
     LEFT JOIN drivers d ON b.driver_id = d.id
     ORDER BY r.route_name"
);

// Document with <!DOCTYPE routes SYSTEM "routes.dtd">
$imp = new DOMImplementation();
$dtd = $imp->createDocumentType("routes", "", "routes.dtd");
$doc = $imp->createDocument(null, "", $dtd);
$doc->encoding = "UTF-8";
$doc->formatOutput = true;

// This line tells the browser to use routes.xsl to display the XML
$doc->appendChild($doc->createProcessingInstruction("xml-stylesheet", 'type="text/xsl" href="routes.xsl"'));

$root = $doc->createElement("routes");
$root->setAttribute("generated", date("Y-m-d H:i"));
$doc->appendChild($root);

while ($r = $result->fetch_assoc()) {
    $route = $doc->createElement("route");
    $route->setAttribute("id", $r["id"]);

    $route->appendChild(makeElement($doc, "name", $r["route_name"]));
    $route->appendChild(makeElement($doc, "fare", number_format($r["fare"], 2, ".", "")));

    if ($r["bus_no"]) {
        $bus = $doc->createElement("bus");
        $bus->appendChild(makeElement($doc, "number", $r["bus_no"]));
        if ($r["driver_name"]) {
            $bus->appendChild(makeElement($doc, "driver", $r["driver_name"]));
        }
        $route->appendChild($bus);
    }

    // Split "A, B, C" into separate <stop> elements
    $stops = $doc->createElement("stops");
    $list = array_filter(array_map("trim", explode(",", $r["stops"])), "strlen");
    if (count($list) === 0) {
        $list = ["Not specified"];
    }
    foreach ($list as $s) {
        $stops->appendChild(makeElement($doc, "stop", $s));
    }
    $route->appendChild($stops);

    $root->appendChild($route);
}

$file = __DIR__ . "/routes.xml";
$doc->save($file);

// Validate the saved file against routes.dtd
libxml_use_internal_errors(true);
$check = new DOMDocument();
$check->load($file);
$valid = $check->validate();

if (isset($_GET["validate"])) {
    // Handy page for your report screenshot
    echo "<h3>XML validation</h3>";
    if ($valid) {
        echo "<p style='color:green'>routes.xml is VALID against routes.dtd.</p>";
    } else {
        echo "<p style='color:red'>routes.xml is NOT valid:</p><ul>";
        foreach (libxml_get_errors() as $e) {
            echo "<li>" . htmlspecialchars(trim($e->message)) . "</li>";
        }
        echo "</ul>";
    }
    echo "<p><a href='routes.xml'>Open routes.xml</a> | <a href='routes.php'>Regenerate and view timetable</a></p>";
    exit;
}

// Apply routes.xsl on the server (works in every browser)
if (!class_exists("XSLTProcessor")) {
    die("The PHP XSL extension is not enabled. Open C:\\xampp\\php\\php.ini, change ;extension=xsl to extension=xsl, then restart Apache.");
}

$xsl = new DOMDocument();
$xsl->load(__DIR__ . "/routes.xsl");

$processor = new XSLTProcessor();
$processor->importStylesheet($xsl);

echo $processor->transformToXML($doc);
exit;