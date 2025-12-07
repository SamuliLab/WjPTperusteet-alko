<script>
// a js addition by Olli who sets cookie(s) by drop down list if 'set filter' button is pressed
// if the first is selected it will delete the cookie(s)
function setCookies() {
    let index = document.getElementById("country").selectedIndex;
    let selected = document.getElementById("country");

    if (index == 0) {
        document.cookie = "country=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
        window.location = "./index.php?page=0";
    } else {
        document.cookie = "country=" + selected.value;
        window.location = "./index.php?page=0&country=" + selected.value;
    }
}
</script>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Alkon hinnasto</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
require("model.php");
require_once("controller.php");

$alkoData = initModel();
$filters = handleRequest();
$alkoProductTable = generateView($alkoData, $filters, 'products');

$rowsFound = count($alkoData);

// priceListDate tulee model.php:n readPriceList():stä
echo "<div id=\"tbl-header\" class=\"alert alert-success\">Alkon hinnasto $priceListDate (Total items $rowsFound)</div>";


// ====== PAGINATION CALCULATIONS ======
$currpage = isset($filters['PAGE']) ? (int)$filters['PAGE'] : 0;
$limit    = isset($filters['LIMIT']) ? (int)$filters['LIMIT'] : 20;

$totalRows  = $rowsFound;
$totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;
$currentPageHuman = $currpage + 1;

$prevpage = ($currpage > 0) ? $currpage - 1 : 0;
$nextpage = ($currpage + 1 < $totalPages) ? $currpage + 1 : $currpage;

$country = isset($_COOKIE['country']) ? "&country=".$_COOKIE['country'] : "";


// SHOW PAGE NUMBER 
echo "<div class='alert alert-info'>Sivu $currentPageHuman / $totalPages</div>";


// ====== NAV BUTTONS ======
echo "<div style='margin-bottom: 15px;'>";
echo "<input type='button' onClick=\"location.href='./index.php?page=$prevpage$country'\" value='prev' class='btn btn-primary mr-2'>";
echo "<input type='button' onClick=\"location.href='./index.php?page=$nextpage$country'\" value='next' class='btn btn-primary mr-3'>";


// ====== COUNTRY DROPDOWN + FILTER BUTTON ======
echo "<input type='button' onClick='setCookies()' value='set filter' class='btn btn-warning mr-2'>";

echo "<form style='display:inline-block;'>
        <select name='country' id='country' class='form-control d-inline-block' style='width:200px;'>
            <option value='sel'>--- select country ---</option>
            <option value='Espanja'>Spain</option> 
            <option value='Kreikka'>Greece</option>
            <option value='Italia'>Italy</option>
            <option value='Suomi'>Finland</option>
            <option value='Ranska'>France</option>
            <option value='Saksa'>Germany</option>
            <option value='Portugali'>Portugal</option>
            <option value='Irlanti'>Ireland</option>
            <option value='Ruotsi'>Sweden</option>
            <option value='Tsekki'>Czechia</option>
            <option value='Itävalta'>Austria</option>
            <option value='Unkari'>Hungary</option>
        </select>
      </form>";
echo "</div>";


// ====== TABLE ======
echo $alkoProductTable;

?>

</body>
</html>
