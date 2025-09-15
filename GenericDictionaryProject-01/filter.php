<?php
header('Content-Type: application/json');

$csvFile = __DIR__ . "/Generics Dictionary - November 2024 uploaded.csv";
if (!file_exists($csvFile)) {
    echo json_encode([]);
    exit;
}

$rows = array_map('str_getcsv', file($csvFile));
$header = array_shift($rows);

// Normalize header names
$headerMap = array_map('strtolower', array_map('trim', $header));

// Indices
$activeIndex = array_search("active ingredient", $headerMap);
$manuIndex   = array_search("manufacturer", $headerMap);
$brandIndex  = array_search("brand", $headerMap);
$mrpIndex    = array_search("mrp incl", $headerMap);

$type = $_GET['type'] ?? '';

$active = trim($_GET['active'] ?? '');
$manufacturer = trim($_GET['manufacturer'] ?? '');
$brand = trim($_GET['brand'] ?? '');
$voice = trim($_GET['voice'] ?? '');

// --- Helper: Unique dropdown values ---
function getUnique($rows, $index, $filters) {
    $options = [];
    foreach ($rows as $row) {
        if (!isset($row[$index])) continue;

        $match = true;
        foreach ($filters as $k => $v) {
            if ($v !== '' && (!isset($row[$k]) || strcasecmp(trim($row[$k]), $v) !== 0)) {
                $match = false;
                break;
            }
        }

        if ($match) {
            $val = trim($row[$index]);
            if ($val === '') continue;
            $options[strtolower($val)] = $val;
        }
    }

    $list = array_values($options);
    sort($list, SORT_NATURAL | SORT_FLAG_CASE);
    return $list;
}

// --- Return dropdown options ---
if ($type === 'active') {
    echo json_encode(getUnique($rows, $activeIndex, []));
    exit;
}
if ($type === 'manufacturer') {
    echo json_encode(getUnique($rows, $manuIndex, [$activeIndex => $active]));
    exit;
}
if ($type === 'brand') {
    echo json_encode(getUnique($rows, $brandIndex, [
        $activeIndex => $active,
        $manuIndex   => $manufacturer
    ]));
    exit;
}

// --- Return search results ---
if ($type === 'search') {
    $results = [];

    // Process voice into keywords
    $voiceKeywords = [];
    if ($voice !== '') {
        $words = preg_split('/\s+/', strtolower($voice));
        $stopwords = ['find','show','give','me','the','a','an','for','of','to','is','what','which','please'];
        foreach ($words as $w) {
            if ($w !== '' && !in_array($w, $stopwords)) {
                $voiceKeywords[] = $w;
            }
        }
    }

    foreach ($rows as $row) {
        if (!isset($row[$activeIndex], $row[$manuIndex], $row[$brandIndex])) continue;

        // Apply dropdown filters
        $matchesDropdowns =
            ($active === '' || strcasecmp(trim($row[$activeIndex]), $active) === 0) &&
            ($manufacturer === '' || strcasecmp(trim($row[$manuIndex]), $manufacturer) === 0) &&
            ($brand === '' || strcasecmp(trim($row[$brandIndex]), $brand) === 0);

        if (!$matchesDropdowns) continue;

        // Apply voice keyword filter
        if (!empty($voiceKeywords)) {
            $rowString = strtolower(implode(" ", $row));
            $found = false;
            foreach ($voiceKeywords as $kw) {
                if (strpos($rowString, $kw) !== false) {
                    $found = true;
                    break;
                }
            }
            if (!$found) continue;
        }

        $results[] = $row;
    }

    // Exclude "Sep Excl" and everything after "MRP Incl"
    $excludeIndexes = [];
    foreach ($headerMap as $idx => $colName) {
        if ($colName === 'sep excl') {
            $excludeIndexes[] = $idx;
        }
    }

    $filteredHeader = [];
    foreach ($header as $idx => $col) {
        if ($mrpIndex !== false && $idx > $mrpIndex) break;
        if (!in_array($idx, $excludeIndexes)) {
            $filteredHeader[] = $col;
        }
    }

    $filteredRows = [];
    foreach ($results as $row) {
        $filteredRow = [];
        foreach ($row as $idx => $cell) {
            if ($mrpIndex !== false && $idx > $mrpIndex) break;
            if (!in_array($idx, $excludeIndexes)) {
                $filteredRow[] = $cell;
            }
        }
        $filteredRows[] = $filteredRow;
    }

    echo json_encode(['header' => $filteredHeader, 'rows' => $filteredRows]);
    exit;
}

echo json_encode([]);
