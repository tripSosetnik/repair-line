<?php
$conn = mysqli_connect("localhost", "dontstopme", "i39fwK285fdg", "orderdb");
if (!$conn) { die("Ошибка: " . mysqli_connect_error());}


$sql = "SELECT * FROM price WHERE id = 1";
if($result = $conn->query($sql)){
    $rowsCount = $result->num_rows; 
    foreach($result as $row){
        $pr_1 = $row["price_1"];
        $pr_2 = $row["price_2"];
        $pr_3 = $row["price_3"];
        $pr_4 = $row["discount"];
$proc = $pr_4/100;
$pr_11 = ($pr_1 * $proc) + $pr_1; $pr_11 = ceil($pr_11);
$pr_12 = ($pr_2 * $proc) + $pr_2; $pr_12 = ceil($pr_12);
$pr_13 = ($pr_3 * $proc) + $pr_3; $pr_13 = ceil($pr_13);
}
}

$sql = "SELECT * FROM phones WHERE id = 1";
if($result = $conn->query($sql)){
    $rowsCount = $result->num_rows; 
    foreach($result as $row){
        $phone_1 = $row["phone_1"];
        $phone_2 = $row["phone_2"];
    }
}

if ($phone_1 == '1') {
    $ph_1_1 = "<a href='tel:89539870093' class='coln'>8 953 987 00 93</a>"; 
    $ph_1_2 = "<a class='co3' href='tel:89539870093'>8 953 987 00 93</a>";
    $ph_1_3 = "<a class='co1' href='tel:89539870093'>8 953 987 00 93</a>";
} else { $ph_1_1 = ''; $ph_1_2 = '';  $ph_1_3 = ''; }

if ($phone_2 == '1') {
    $ph_2_1 = "<br><a class='co3' href='tel:89528760763'>8 952 876 07 63</a>"; 
    $ph_2_2 = "<br><a class='co1' href='tel:89528760763'>8 952 876 07 63</a>"; 
} else { $ph_2_1 = '';  $ph_2_2 = ''; }

if (($phone_1 == 0) && ($phone_2 == 1)) {
    $ph_1_1 = "<a href='tel:89528760763' class='coln'>8 952 876 07 63</a>"; 
    $ph_1_2 = "<a class='co3' href='tel:89528760763'>8 952 876 07 63</a>";
    $ph_1_3 = "<a class='co1' href='tel:89528760763'>8 952 876 07 63</a>";
    $ph_2_1 = '';  $ph_2_2 = '';
}




// Улучшенная обработка дня недели
$days = [
    1 => "понедельник",
    2 => "вторник", 
    3 => "среду",
    4 => "четверг",
    5 => "пятницу",
    6 => "субботу",
    7 => "воскресенье"
];

$today = (int)date('N');
$head_1 = isset($days[$today]) ? "Суперакция в {$days[$today]}!" : "Суперакция!";

// Улучшенная обработка регионов
$regions = [
    'n' => [
        'reg_1' => 'Новороссийск',
        'reg_2' => 'Новороссийске', 
        'reg_3' => 'Мысхако',
        'reg_4' => 'Раевская',
        'reg_5' => 'Гайдук',
        'reg_6' => 'Абрау-Дюрсо'
    ],
    't' => [
        'reg_1' => 'Темрюк',
        'reg_2' => 'Темрюке',
        'reg_3' => 'Голубицкая',
        'reg_4' => 'Кучугуры', 
        'reg_5' => 'Стрелка',
        'reg_6' => 'Курчанская'
    ]
];

// Регион по умолчанию
$default_region = [
    'reg_1' => 'Анапа',
    'reg_2' => 'Анапе',
    'reg_3' => 'Гай-Кодзор',
    'reg_4' => 'Сукко',
    'reg_5' => 'Су-Псех', 
    'reg_6' => 'Анапская'
];

$region_code = $_GET['r'] ?? '';
$current_region = $regions[$region_code] ?? $default_region;

// Извлекаем переменные региона
extract($current_region, EXTR_SKIP);


$reg_1 = isset($reg_1) ? htmlspecialchars($reg_1, ENT_QUOTES, 'UTF-8') : '';
$reg_2 = isset($reg_2) ? htmlspecialchars($reg_2, ENT_QUOTES, 'UTF-8') : '';
$reg_3 = isset($reg_3) ? htmlspecialchars($reg_3, ENT_QUOTES, 'UTF-8') : '';
$reg_4 = isset($reg_4) ? htmlspecialchars($reg_4, ENT_QUOTES, 'UTF-8') : '';
$reg_5 = isset($reg_5) ? htmlspecialchars($reg_5, ENT_QUOTES, 'UTF-8') : '';
$reg_6 = isset($reg_6) ? htmlspecialchars($reg_6, ENT_QUOTES, 'UTF-8') : '';

$phone1 = isset($phone1) ? htmlspecialchars($phone1, ENT_QUOTES, 'UTF-8') : '';
$phone2 = isset($phone2) ? htmlspecialchars($phone2, ENT_QUOTES, 'UTF-8') : '';
$head_1 = isset($head_1) ? htmlspecialchars($head_1, ENT_QUOTES, 'UTF-8') : '';




?>



<!-- 

Паша: r699T3fO513
Нико: Alex
Alexiy2 
Alexxxiy2


kraken2trfqodidvlh4aa337cpzfrhdlfldhve5nf7njhumwr7instad.onion

kraken4qzqnoi7ogpzpzwrxk7mw53n5i56loydwiyonu4owxsh4g67yd.onion

kraken6gfkraken5af44k24fwzohe6fvqfgxfsee4lgydb3ayzkfhlzqhuwlo33ad.onion6o4rxewycqwjgfchzgxyfeoj5xafqbfm4vgvyaig2vmxvyd.onion
kraken7jmgt7yhhe2c4iyilthnhcugfylcztsdhh7otrr6jgdw667pqd.onion
kraken13.at

kraken4qzqnoi7ogpzpzwrxk7mw53n5i56loydwiyonu4owxsh4g67yd.onion


-->
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--[if lt IE 9]>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.min.js"></script>
<![endif]-->
<meta name="application-name" content="&nbsp;"/>
<link rel="icon" href="favicon.ico" type="image/x-icon">
<meta name="msapplication-TileColor" content="#FFFFFF" />
<title>Натяжные потолки в <?= $reg_2 ?> и районе</title>
<meta name="description" content="Натяжные потолки — самый гладкий и элегантный финиш для вашего пространства. ">
<meta name="keywords" content="">
<meta name="author" content="DangerMaster">
<meta property="og:title" content="Идеальный потолок. Лаконично. Чисто. Надолго." />
<meta property="og:url" content="repair-line.ru" />
<meta property="og:image" content="i/np.jpg" />
</head>
<body>


<style media="screen">
html, body, div, span, applet, object, iframe,h1, h2, h3, h4, h5, h6, p, blockquote, pre,a, abbr, acronym, address, big, cite, code,del, dfn, em, img, ins, kbd, q, s, samp,
small, strike, strong, sub, sup, tt, var, b, u, i, center,dl, dt, dd, ol, ul, li,fieldset, form, label, legend, table, caption, tbody, tfoot, thead, tr, th, td,
article, aside, canvas, details, embed,figure, figcaption, footer, header, hgroup,menu, nav, output, ruby, section, summary, time, mark, audio, video {
margin: 0;
padding: 0;
border: 0;
font-size: 100%;
font: inherit;
vertical-align: baseline;
font-family: sans-serif;
overflow-x:hidden;
}
body, p, ul, li, legend, label, div, a {font-family: 'Chiron GoRound TC';}
.header {
color: #443e38;
font-size: 22px;
font-family: 'Chiron GoRound TC';
}
.l {
margin-top: -70px;
width: 100%;
width: calc(100%-10px);
max-width: 550px;
height: 100%;
display: block;
margin: 0 auto;
margin-top: -500px;
}
.h {
width: 100%;
width: calc(100%-10px);
max-width: 100%;
height: 100%;
display: block;
}
.wrapper1 {
width: 100%;
width: calc(100%-10px);
height: auto;
}
.l1 {
background-color: #000000a8;
padding: 10px 30px 10px 30px;
border-radius: 45px;
margin: 0 auto;
text-align: center;
}
.l2 span {
color: #ff0011;
font-size: 92px;
vertical-align: -15px;
}
.l2 {
color: #ffffff;
font-size: 50px;
}
.call {
position: absolute;
}
.full {
position: fixed;
top: 0;
left: 0;
width: 85%;
width: calc(100% - 25px);
display: block;
background: #FFFFFF;
padding: 5px 25px;
border-bottom: 1px solid #0000003b;
margin: 0 auto;
z-index: 8000;
}
.fu1 {
margin: 0 auto;
max-width: 1450px;
}
.left {
width: 50%;
float: left;
}
.right {
width: 50%;
float: right;
text-align: right;
padding-right: 15px;
color: #ffffff;
}
.col {
float: left;
text-align: left;
font-size: 17px;
margin-bottom: 0px;
margin-top: 3px;
font-weight: 300;
}
.coln {
font-size: 20px;
color: #307abf;
font-weight: 400;
text-decoration: none;
white-space: nowrap;
display: inline-block;
border: none;
}
.h2 {margin-top: 66px;}
.h3, .h4, .h5 {
color: #ffffff;
font-size: 52px;
text-align: center;
text-shadow: 3px 0 #000000, -2px 0 #000000, 0 2px #000000, 0 -2px #000000, 1px 1px #000000, -1px -1px #000000, 0px -1px #000000, -1px 1px #000000;
}
.h3 {
font-size: 40px;
padding-bottom: 15px;
padding-top: 30px;
}
.h11 {font-size: 18px;text-decoration: underline;}
.h7 {font-size: 25px;}
.h4 {
font-size: 30px;
padding-top: 20px
}
.h5 {font-size: 18px;}
.h5 span {
font-size: 10vw;
font-weight: bold;
font-family: unset;
}
.h6 {
font-size: 13px;
color: #f1f0f090;
text-align: center;
}
.iimg {width: 30px;}
.mbg {
background-image: url("i/1.webp");
background-position: top;
width: 100%;width: calc(100%-10px);
}
.mfull {
margin: 0 auto;
width: 100%;width: calc(100%-10px);
}
.f2 {
width: 100%;width: calc(100%-10px);
margin: 0 auto;
}
.b1 {
box-sizing: border-box;
-webkit-appearance: none;
-moz-appearance: none;
appearance: none;
background-color: transparent;
border: 2px solid #E54D42;
border-radius: 15px;
color: #E54D42;
cursor: pointer;
align-self: center;
font-size: 1rem;
font-weight: 400;
line-height: 1;
margin: 20px 0px;
padding: 1.2em 2.8em;
text-decoration: none;
text-align: center;
font-weight: 700;
transition: box-shadow 300ms ease-in-out, color 300ms ease-in-out;
}
.b1:hover {
box-shadow: 0 0 40px 40px #E54D42 inset;
color: #fff;
outline: 0;
}
.h9 {
background-color: #00000099;
max-width: 480px;
margin: 0 auto;
border-radius: 50px 50px 0px 0px;
padding:5px;
}
.menu-toggle {
top: 20px;
right: 20px;
background: #333;
color: white;
border: none;
padding: 10px 15px;
margin: 5px 0px;
cursor: pointer;
border-radius: 5px;
box-sizing: border-box;
z-index: 1000;
}
.clean {clear: both;}
</style>

<!-- header-->
<header class="header">
<div class="full"><div class="fu1">
<div class="left">
<div class="call">
<p class="col">Звоните сейчас:</p><br/><i class="fas fa-phone"></i>
<?= $ph_1_1 ?>
</div>
</div>
<div class="right">
<button class="menu-toggle" id="menuToggle">☰ Меню</button>   <!-- Иеонка - гамбургер (мнню) -->
</div>
</div>
</div>
</header>


<!-- New header -->
<style>
.he_1 { 
background-repeat: no-repeat;
background-position-x: -60px;
margin-top: 65px;
}
.lef_1 {
display: block;
float: left;
width: 40%;
}
.lef_2 {
display: block;
float: left;
width: 30px;
height: 100%;
min-height: 660px;
background-repeat: no-repeat;
object-fit: fill;
position: relative;
}

.rig_1 {
display: block;
float: left;
}
.h33, .h43, .h53, .h63, .h113, .h73 {
color: #222220;  
text-align: left;
}
.h53 {
font-size: 18px;
}
.bol {
font-weight: bold;
}
.hh1 {
margin-top: 33px;
color: #222220;
font-size: 3rem;
}
.hh2 {
color: #222220;
font-size: 2rem;
}
.hh3 {
color: #222220;
font-size: 1.3rem;
margin-top: 20px;
}
.limg {
position: absolute;
left: -170px;
}
.h433 {
margin: 30px 70px 30px 0px;
padding: 15px;
border: 2px solid #E54D42;
border-radius: 30px;
}
.h43 {
color: #E54D42;
font-size: 22px;
}
.bg1 {
width: 100%;
max-width: 50px;;
}
.pro { 
font-size: 20px;
}
.h63 {opacity: 0.8;
font-size: 14px;}

.l2 {
float: left;
margin-left: -105px;
max-height: 653px;
}
.r2 {
float: right;
margin-right: -100px;
}
/* New style */
.header_1 {
background-image: url(i/left.png), url(i/bg1.png);
background-position:  left, left; 
background-position-x: -110px, 970px;
background-repeat: no-repeat, no-repeat;
display: block;
margin: 0 auto;
padding: 50px 0px 30px 248px;
margin-top: 57px;
}
@media (max-width: 1666px) {.header_1 {
background-position-x: -225px, 780px;
padding: 50px 0px 30px 145px;
}}

@media (max-width: 1550px) {.header_1 {
background-position-x: -255px, 640px;
padding: 50px 0px 30px 90px;
}
.lef_1 {width: 60%;}
.h433 {width: 55%;}
}
@media (max-width: 1100px) {.header_1 {
background-position-x: -255px, 490px;}
.hh1 { font-size: 2.5rem;}
.hh2 { font-size: 1.5rem;}
}
@media (max-width: 900px) {.header_1 {
background-image: url(i/left.png), url(i/bg2.png);
background-position-x: -255px, 0px;
background-position-y: 0px, 570px;
background-size: auto, 100%;
padding: 50px 0px 476px 145px;
}
.lef_1 {width: 70%;}
.h433 {width: 85%;}
}
@media (max-width: 710px) {.header_1 {
background-position-x: -255px, 0px;
background-position-y: 0px, 490px;
padding: 50px 0px 460px 90px;}
.lef_1 {width: 80%;}
}
@media (max-width: 630px) {.header_1 {background-position-y: 0px, 575px; padding: 50px 0px 460px 90px;}}
@media (max-width: 580px) {.header_1 {
background-position-y: 0px, 615px;
padding: 50px 0px 440px 90px;
}
}
@media (max-width: 545px) {.header_1 {
background-position-y: 0px, 580px;
padding: 50px 0px 375px 70px;}
.hh1 { font-size: 1.8rem;}
.hh2 { font-size: 1.2rem;}
.hh3 { font-size: 1rem;}
.b1 {width: 90%;}
.h433 {padding: 10px; border-radius: 5px;width: 75%;font-size: 14px;}
.h43 {font-size: 18px;}
}
@media (max-width: 470px) {.header_1 {padding: 50px 0px 360px 70px;background-position-y: 0px, 620px;} }

@media (max-width: 400px) {
.header_1 {
background-position-y: 0px, 610px;
padding: 50px 0px 235px 70px;}

}
@media (max-width: 340px) {
.header_1 {
background-position-x: -285px, 0px;
background-position-y: 0px, 555px;
padding: 30px 0px 240px 36px;
}

.hh1 { font-size: 1.8rem;margin-top: 15px;}
.lef_1 { width: 93%; }
.b1 { font-size: 16px; padding: 10px;}
}
@media (max-width: 290px) {.header_1 {background-position-y: 0px, 560px; padding: 30px 0px 170px 30px;}}
@media (max-width: 260px) {.header_1 {background-position-y: 0px, 600px; padding: 30px 0px 150px 29px;}}
@media (max-width: 240px) {.header_1 {background-position-y: 0px, 630px; padding: 30px 0px 160px 29px;}}
</style>

<header class="header_1">
<div class="lef_1">
<img class="log" src="i/logo.png" alt="Линия ремонта">
<h1 class="hh1">Натяжные <span class="bol">потолки</span> </h1>
<h2 class="hh2">без запаха <span class="bol">за 1 день</span></h2>
<h3 class="hh3"><span class="bol">в <?php echo "$reg_2"; ?> </span> и районе</h3>
<div class="h433">
<p class="h43"><?php echo "$head_1"; ?></p>
<p class="h53">Оставь заявку <span class="bol">на замер сегодня*</span> и получи супер-скидку <span class="bol pro"><?php echo "$pr_4"?>% </span>на все виды потолков!</p>
</div>
<p class="h63">*Акция продлится до полуночи по Московскому времени</p>
<button class="b1">Оставить заявку</button><br>
</div>
</header>

<!-- END New header -->




<style media="screen">
.mc {
padding: 5px;
width: 88%;
width: calc(100%-10px);
max-width: 1400px;
margin: 0 auto;
}
.h02 {
text-align: center;
font-size: 25px;
margin-top: 70px;
margin-bottom: 25px;
}
.pr {
text-align: center;
margin-top: 15px;
border: 1px solid #5c6a7740;
border-bottom: 3px solid #E54D42;
padding: 15px 0px;
width: calc(33% - 30px);
float: left;
margin: 10px;
}
.pr_1, .pr_3  {
text-decoration: line-through;
color: #E54D42;
font-size: 26px;
font-weight: 600;
}
.pr_4, .pr_6  {
text-decoration: line-through;
color: #E54D42;
font-size: 26px;
font-weight: 600;
display: block;
float: left;
margin-top: 20px;
}
.pr_9  {
font-size: 26px;
font-weight: 600;
display: block;
float: left;
margin-top: 20px;
}
.psum {margin-top: 25px;}
.h5 span { font-size: 10vw; }
.pr_2  {
position: absolute !important;
font-weight: 200;
text-decoration: none;
color: #99A2AA;
font-size: 16px;
}
.pr_3  {
color: #1c5023;
text-decoration: none;
}
.pr_5 {
color: #99A2AA;
font-size: 13px;
margin-bottom: 10px
}
.pr_6  {
font-size: 18px;
color: #5C6A77;
font-weight: 600;
margin: 10px 10px;
padding-bottom: 5px;
display: contents;
}
.pr_7  {
margin-bottom: 15px !important;
color: #5C6A77;
font-size: 14px;
line-height: 30px;
border-top: 2px solid #5c6a7740;
margin-top: 20px;
padding-top: 10px;
text-align: left;
padding: 10px 20px;
}
.ybg { background-color: #ffffa6;}
.mid { margin-top: -30px; margin-bottom: 80px;}

@media (max-width: 800px) {
.pr {
width: calc(100% - 30px);
float: left;
margin: 10px;
}}
@media (min-width: 1500px) {.h5 span {  font-size: 8vw;}}
.mbg { background-image: url("i/natyazhnoy_potolok.webp"); }

</style>

<div class="mc">
<div class="mid" id="price"> </div>
<h2 class="h02">Выберите подходящую стоимость потолка:</h2>
<div class="pr">
<h2 class="pr_1"><?php echo "$pr_11"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<h2 class="pr_3"><?php echo "$pr_1"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<p class="pr_5">По акции</p>
<h2 class="pr_6">Эконом</h2>
<p class="pr_7">
- <b>Без запаха</b> <br>
- Не производят блики и не отражают свет <br>
- Базовые материалы <br>
- Гарантия на монтаж 1 год <br>
- Гарантия на материалы 12 лет <br>
- Не пропускают воду <br>
- Установка с помощью нагрева
</p></div>

<div class="pr">
<h2 class="pr_1"><?php echo "$pr_12"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<h2 class="pr_3"><?php echo "$pr_2"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<p class="pr_5">По акции</p>
<h2 class="pr_6">Бизнес</h2>
<p class="pr_7">
- <b>Без запаха</b> <br>
- Материалы по Европейским стандартам<br>
- Имеют пожарный сертификат класса км2<br>
- Гарантия на монтаж 3 года<br>
- Гарантия на материалы 12 лет<br>
- Не пропускают воду<br>
- Возможна установка без нагрева
</p></div>

<div class="pr">
<h2 class="pr_1"><?php echo "$pr_13"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<h2 class="pr_3"><?php echo "$pr_3"?> <span class="pr_2">Руб/м<sup>2</sup></span></h2>
<p class="pr_5">По акции</p>
<h2 class="pr_6">Премиум</h2>
<p class="pr_7">
- <b>Без запаха</b> <br>
- Материалы премиум класса от ведущих Европейских производителей<br>
- Строгий контроль качества руководством<br>
- Гарантия на монтаж 3 года<br>
- Гарантия на материалы 25 лет<br>
- Пожарный сертификат класса км2<br>
- Не пропускают воду<br>
- Решения от ведущих дизайнеров интерьера
</p></div>

<div class="clean"></div></div> <!-- End Выберите подходящую стоимость потолка -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@200..900&family=Marck+Script&family=Raleway:ital,wght@0,100..900;1,100..900&family=Zen+Maru+Gothic&display=swap" rel="stylesheet">

<style media="screen">
.f1 {margin: 20px 10px;}
.f2 {
margin-bottom:  10px;
font-weight: 600;
}
.f3 {font-size: 15px;}
.f4 {
border: 1px solid #0000003b;
padding: 3px;
width: 50px;
margin-bottom: 10px;
}
.f1 sup{
font-size: 11px;
vertical-align: super;
}
.f5 {margin-bottom: 10px;}
.sum1 {font-weight: 600; }
#summa {display: none;}
#cat4_1 { width: 150px;}

</style>

<div class="mc">
<div class="mid" id="calc"></div>
<h2 class="h02">Честный калькулятор расчета стоимости натяжного потолка</h2>

<form class="" action="index.html" method="post">

<fieldset  class="f1"><legend class="f2">Выберите категорию натяжного плтолка:</legend>
<div><input class="f5" type="radio" id="cat1_1" name="cat1_1" value="<?php echo "$pr_1"?>" checked /><label class="f3" for="cat1_1">Эконом</label></div>
<div><input class="f5" type="radio" id="cat1_2" name="cat1_1" value="<?php echo "$pr_2"?>"><label class="f3" for="cat1_2">Бизнес</label></div>
<div><input class="f5" type="radio" id="cat1_3" name="cat1_1" value="<?php echo "$pr_3"?>"><label class="f3" for="cat1_3">Премиум</label></div>
</fieldset>

<fieldset  class="f1"><legend class="f2">Выберите размеры:</legend>
<div><input class="f4" type="number" id="cat2_1" name="cat2_1" value="10"> м<sup>2</sup><label class="f3" for="cat2_1"> Площадь потолка</label></div>
<div><input class="f4" type="number" id="cat2_2" name="cat2_2" value="0"><label class="f3" for="cat2_2"> Количество труб</label></div><!-- +1200 -->
<div><input class="f4" type="number" id="cat2_3" name="cat2_3" value="4"><label class="f3" for="cat2_3"> Количество углов</label></div><!-- +500 -->
</fieldset>

<fieldset  class="f1"><legend class="f2">Освещение:</legend>
<div><input class="f4" type="number" id="cat3_1" name="cat3_1" value="0"><label class="f3" for="cat3_1"> Количество люстр</label></div><!-- +1500 -->
<div><input class="f4" type="number" id="cat3_2" name="cat3_2" value="4" /><label  class="f3" for="cat3_2"> Количество точечных светильников</label></div><!-- +1000 -->
</fieldset>

<div id="summa">
<h3 class="sum1">Приблизительная стоимость вашего натяжного потолка (с учетом установки):</h3>
<p class="pr_4" id="summa_1"></p> <p class="psum"> руб - без скидки<p><div class="clean"></div>
<p class="pr_9" id="summa_2"></p> <p class="psum"> руб - со скидкой<p>
<!-- <fieldset class="f1"><div><input class="f4" placeholder="8 953 987 00 93" type="text" id="cat4_1" name="cat4_1"><button type="button" id="ord" name="button">Заказать</button></div></fieldset> -->
</div>
<button type="button" class="cbtn" id="calcul" name="button">Рассчитать стоимость</button>
</form>
</div><!-- End Калькулятор расчета стоимости натяжного потолка-->

<style media="screen">
.us {
display: block;
float: left;
width: 33.3333%;
}
.us_0 {
display: block;
float: left;
width: 60px;
height: 90px;
margin-right: 28px;
}
.us_1 {
display: block;
float: left;
font-size: 18px;
padding-top: 38px;
font-family: 'Chiron GoRound TC';
}
.cbtn {
font-family: 'Chiron GoRound TC';
background-color: #307abf;
color: #ffffff;
border: 0px;
padding: 10px 20px;
font-size: 18px;
cursor: pointer;
}
.cbtn:hover {background-color: #2980b9;}
@media (max-width: 1122px) {.us { width: 45%; margin-left: 15px;}.us_0 {width: 50px; height: 50px;}.us_1 {font-size: 17px; padding-top: 15px; margin-left: 15px;}}
@media (max-width: 758px) {.us { width: 100%;width: calc(100%-10px); margin: 20px; margin-left: 0px; }}

</style>

<div class="mc">
<h2 class="h02">Почему выбирают именно наши натяжные потолки?</h2>
<div class="us"><img class="us_0" src="i/ruler.svg"><h3 class="us_1">Бесплатный замер</h3><p class="us_2"></p></div>
<div class="us"><img class="us_0" src="i/clock.svg" width="100" height="100"><h3 class="us_1">Установка за 1 день</h3><p class="us_2"></p></div>
<div class="us"><img class="us_0" src="i/document.svg" width="100" height="100"><h3 class="us_1">Гарантия до 15 лет</h3><p class="us_2"></p></div>
<div class="us"><img class="us_0" src="i/clean.svg" width="100" height="100"><h3 class="us_1">Чистый монтаж</h3><p class="us_2"></p></div>
<div class="us"><img class="us_0" src="i/eco.svg" width="100" height="100"><h3 class="us_1">Современные материалы</h3><p class="us_2"></p></div>
<div class="us"><img class="us_0" src="i/construction.svg" width="100" height="100"><h3 class="us_1">Опытные монтажники</h3><p class="us_2"></p></div>
<div class="clear"></div></div> <!-- End Почему выбирают именно наши натяжные потолки -->

<script src="jq/jq.js"></script>
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
(function(m,e,t,r,i,k,a){
m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
m[i].l=1*new Date();
for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
})(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=104230803', 'ym');
ym(104230803, 'init', {ssr:true, webvisor:true, trackHash:true, clickmap:true, ecommerce:"dataLayer", accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/104230803" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-V06NM0KVB3"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-V06NM0KVB3');

jQuery( document ).ready( function() { // Калькулятор стоимости НП
$(function(){
$("#calcul").click(function () {
if ($('#cat1_1').is(':checked')){ var cat1 = $("#cat1_1").val(); var cat1 = +cat1; } // Эконом
if ($('#cat1_2').is(':checked')){ var cat1 = $("#cat1_2").val(); var cat1 = +cat1; } // Бизнес
if ($('#cat1_3').is(':checked')){ var cat1 = $("#cat1_3").val(); var cat1 = +cat1; } // Премиум
var cat2 = $("#cat2_1").val(); var cat2 = +cat2; // площадь потолка
var cat3 = $("#cat2_2").val(); var cat3 = +cat3; // количество труб
var cat4 = $("#cat2_3").val(); var cat4 = +cat4; // количество углов
var cat5 = $("#cat3_1").val(); var cat5 = +cat5; // количество люстр
var cat6 = $("#cat3_2").val(); var cat6 = +cat6; // количество светильников
var cat7  = 1200; var cat7 = +cat7; // Цена 1 трубы
var cat8  = 500;  // Цена 1 угла
var cat9  = 1500; // Цена 1 люстры
var cat10 = 1000; // Цена 1 светильника
var tallage = 0.<?php echo "$pr_4"?>; // Скидка
var cat3 = cat3 * cat7; // Сумма труб
var cat4 = cat4 * cat8; // Сумма углов
var cat5 = cat5 * cat9; // Сумма люстр
var cat6 = cat6 * cat10;// Сумма светильников
var psumm = (cat1 * cat2) + cat3 + cat4 + cat5 + cat6; var psumm =  Math.ceil(psumm) // стоимость потолка
var percent = psumm*tallage;
var psumm2 = psumm + percent; var psumm2 =  Math.ceil(psumm2) // сумма с процентами
$("#summa_1").html(psumm2);
$("#summa_2").html(psumm);
$("#summa").show();
});
})
$(function(){                    // Показать доп. галлерею
$("#show_this_2").click(function () {
$("#show_this_3").show();
$("#show_this_2").hide();
});
})    // END Показать доп. галлерею

$(function(){                    // Показать доп. галлерею
$("#show_this").click(function () {
$("#show_this_1").show();
$("#show_this").hide();
});
})    // END Показать доп. галлерею
})
</script>

<style media="screen">
.ig {
width: 33%;
width: calc(25% - 5px); border-radius: 10px;
transition: all 0.3s ease;}
.ig:hover {border-radius: 50px;}
#show_this, .show_this { text-decoration: underline; text-align: center; color: #307abf; font-size: 16px; margin-top: 20px; cursor: pointer;}
#show_this_1, #show_this_3 {display: none;}
.clear {clear: both;}
@media (max-width: 800px) {.ig {width: calc(33.3333% - 3px);}}
</style>
<div class="mc mc2"> <div class="mid" id="photo"></div><!--  Фотогалерея -->
<h2 class="h02 mc2">Фотогалерея</h2>

<link href="lb/dist/css/lightbox.css" rel="stylesheet" />
<script src="lb/dist/js/lightbox.js"></script>
<a href="i/g/0001.jpg" data-title="Белый матовый натяжной потолок в коридоре со световыми линиями" data-lightbox="roadtrip"><img class="ig" src="i/g/0001_min.jpg" alt="Белый матовый натяжной потолок  в коридоре со световыми линиями"></a>
<a href="i/g/0005.jpg" data-title="Белая вставка в натяжной потолок" data-lightbox="roadtrip"><img class="ig" src="i/g/0005_min.jpg" alt="Белая вставка в натяжной потолок"></a>
<a href="i/g/0006.jpg" data-title="Теневой профиль для натяжного потолка" data-lightbox="roadtrip"><img class="ig" src="i/g/0006_min.jpg" alt="Теневой профиль для натяжного потолка"></a>
<a href="i/g/0007.jpg" data-title="Натяжной потолок в спальне" data-lightbox="roadtrip"><img class="ig" src="i/g/0007_min.jpg" alt="Натяжной потолок в спальне"></a>
<a href="i/g/0002.jpg" data-title="Белый матовый натяжной потолок в коридоре со световыми линиями" data-lightbox="roadtrip"><img class="ig" src="i/g/0002_min.jpg" alt="Белый матовый натяжной потолок в коридоре со световыми линиями"></a>
<a href="i/g/0008.jpg" data-title="Серый натяжной потолок с теневым профилем" data-lightbox="roadtrip"><img class="ig" src="i/g/0008_min.jpg" alt="Серый натяжной потолок с теневым профилем"></a>
<a href="i/g/0010.jpg" data-title="Белый матовый натяжной потолок с трековым освещением" data-lightbox="roadtrip"><img class="ig" src="i/g/0010_min.jpg" alt="Белый матовый натяжной потолок с трековым освещением"></a>
<a href="i/g/0009.jpg" data-title="Натяжной потолок с круговым освещением" data-lightbox="roadtrip"><img class="ig" src="i/g/0009_min.jpg" alt="Натяжной потолок с круговым освещением"></a>
<a href="i/g/0003.jpg" data-title="Белый матовый натяжной потолок с трековым освещением" data-lightbox="roadtrip"><img class="ig" src="i/g/0003_min.jpg" alt="Белый матовый натяжной потолок с трековым освещением"></a>
<a href="i/g/0011.jpg" data-title="Трековый шинопровод next 2 м с софитами" data-lightbox="roadtrip"><img class="ig" src="i/g/0011_min.jpg" alt="Трековый шинопровод next 2 м с софитами"></a>
<a href="i/g/0004.jpg" data-title="Белый матовый натяжной потолок в комнате со световыми линиями" data-lightbox="roadtrip"><img class="ig" src="i/g/0004_min.jpg" alt="Белый матовый натяжной потолок в комнате со световыми линиями"></a>
<a href="i/g/0012.jpg" data-title="Точечное освещение на натяжном потолке" data-lightbox="roadtrip"><img class="ig" src="i/g/0012_min.jpg" alt="Точечное освещение на натяжном потолке"></a>

<p id="show_this">Показать ещё</p>
<div id="show_this_1">
<a href="i/g/0013.jpg" data-title="Точечные светильники и световые линии на натяжном потолке" data-lightbox="roadtrip"><img class="ig" src="i/g/0013_min.jpg" alt="Точечные светильники и световые линии на натяжном потолке"></a>
<a href="i/g/0014.jpg" data-title="Световые линии на натяжном потолке" data-lightbox="roadtrip"><img class="ig" src="i/g/0014_min.jpg" alt="Световые линии на натяжном потолке"></a>
<a href="i/g/0015.jpg" data-title="Процесс монтажа световых линий" data-lightbox="roadtrip"><img class="ig" src="i/g/0015_min.jpg" alt="Процесс монтажа световых линий"></a>
<a href="i/g/0016.jpg" data-title="Световые линии, расположенные рядом" data-lightbox="roadtrip"><img class="ig" src="i/g/0016_min.jpg" alt="Световые линии, расположенные рядом"></a>
<a href="i/g/0017.jpg" data-title="Контурный профиль с подстветкой в санузле" data-lightbox="roadtrip"><img class="ig" src="i/g/0017_min.jpg" alt="Контурный профиль с подстветкой в санузле"></a>
<a href="i/g/0018.jpg" data-title="Точечные светильники 200мм" data-lightbox="roadtrip"><img class="ig" src="i/g/0018_min.jpg" alt="Точечные светильники 200мм"></a>
<a href="i/g/0019.jpg" data-title="Световые линии, расположенные рядом" data-lightbox="roadtrip"><img class="ig" src="i/g/0019_min.jpg" alt="Световые линии, расположенные рядом"></a>
<a href="i/g/0020.jpg" data-title="Световые линии" data-lightbox="roadtrip"><img class="ig" src="i/g/0020_min.jpg" alt="Световые линии"></a>
<a href="i/g/0021.jpg" data-title="Световые линии в шахматном порядке" data-lightbox="roadtrip"><img class="ig" src="i/g/0021_min.jpg" alt="Световые линии"></a>
<a href="i/g/0022.jpg" data-title="Контурный профиль и точечные светильники на бежевом натяжном потолке" data-lightbox="roadtrip"><img class="ig" src="i/g/0022_min.jpg" alt="Световые линии в шахматном порядке"></a>
<a href="i/g/0023.jpg" data-title="Теневой профиль и точечные светильники на белом натяжном потолке в санузле" data-lightbox="roadtrip"><img class="ig" src="i/g/0023_min.jpg" alt="Контурный профиль и точечные светильники на бежевом натяжном потолке"></a>
<a href="i/g/0024.jpg" data-title="Световые линии толщиной 1,5см на белом матовом натяжном потолке" data-lightbox="roadtrip"><img class="ig" src="i/g/0024_min.jpg" alt="Световые линии толщиной 1,5см на белом матовом натяжном потолке"></a>
<a href="i/g/0025.jpg" data-title="Теневой врофиль с системой встроенного карниза скрытого монтажа" data-lightbox="roadtrip"><img class="ig" src="i/g/0025_min.jpg" alt="Теневой врофиль с системой встроенного карниза скрытого монтажа"></a>
<a href="i/g/0026.jpg" data-title="Теневой профиль системы EUROKRAAB" data-lightbox="roadtrip"><img class="ig" src="i/g/0026_min.jpg" alt="Теневой профиль системы EUROKRAAB"></a>
<a href="i/g/0027.jpg" data-title="Световые линии и профиль с системой встроенного карниза скрытого монтажа ПК-5" data-lightbox="roadtrip"><img class="ig" src="i/g/0027_min.jpg" alt="Световые линии и профиль с системой встроенного карниза скрытого монтажа ПК-5"></a>
<a href="i/g/0028.jpg" data-title="Теневой профиль, люстра и световые линии 3см на кухне" data-lightbox="roadtrip"><img class="ig" src="i/g/0028_min.jpg" alt="Теневой профиль, люстра и световые линии 3см на кухне"></a>
<a href="i/g/0029.jpg" data-title="Белый натяжной потолок на кухне" data-lightbox="roadtrip"><img class="ig" src="i/g/0029_min.jpg" alt="Белый натяжной потолок на кухне"></a>
<a href="i/g/0030.jpg" data-title="Световые линии в зале" data-lightbox="roadtrip"><img class="ig" src="i/g/0030_min.jpg" alt="Световые линии в зале"></a>
</div>
</div><!-- /Фотогалерея -->

<style media="screen">
.hw1 {
float: left;
display: block;
width: 23%;
padding: inherit;
text-align: center;
font-family: 'Chiron GoRound TC';
}
.hw3 {
font-size: 28px;
display: block;
border: 2px solid #307abf;
border-radius: 50%;
margin-bottom: 15px;
width: 55px !important;
height: 45px;
margin: 0 auto;
padding-top: 10px;
font-family: 'Chiron GoRound TC';
}
.hw5 {
color: #307abf;
font-weight: 600;
font-size: 16px;
margin-top: 15px;
min-height: 40px;
font-family: 'Chiron GoRound TC';
}
.hw6 {
font-size: 14px;
margin-top: 5px;
margin-bottom: 20px;
font-family: 'Chiron GoRound TC';
}
.h6 {font-size: 13px;font-family: 'Chiron GoRound TC'; padding: 10px;}
@media (max-width: 650px) {
.hw1 { width: calc(100% - 18px); }
.hw5 { min-height: 20px; }
}
</style>

<div class="mc"><h2 class="h02">Как мы работаем</h2><!-- Как мы работаем -->
<div class="hw1"><div class="hw2"><span class="hw3">1</span><div class="hw4"><h3 class="hw5">Заявка или звонок</h3><p class="hw6">Бесплатный выезд замерщика</p></div></div></div>
<div class="hw1"><div class="hw2"><span class="hw3">2</span><div class="hw4"><h3 class="hw5">Замер и расчет </h3><p class="hw6">Точный расчет стоимости и подписание договора</p></div></div> </div>
<div class="hw1"><div class="hw2"><span class="hw3">3</span><div class="hw4"><h3 class="hw5">Изготовление и монтаж</h3><p class="hw6">Изготовление полотна за 1-3 дня и чистый монтаж за 3-4 часа</p></div></div></div>
<div class="hw1"><div class="hw2"><span class="hw3">4</span><div class="hw4"><h3 class="hw5">Наслаждение результатом</h3><p class="hw6">Вы принимаете работу и получаете гарантию</p></div></div></div>
<div class="clean"></div></div><!-- END Как мы работаем -->

<!-- Аккордеон -->
<style media="screen">
.aw{
padding:0px;
background:#fff;
float:left;
width: 100%;width: calc(100%-10px);
box-sizing:border-box;
box-shadow: 0 1.5em 85px 0 rgba(0, 0, 0, 0.2);
margin: 0 auto;
font-family: 'Chiron GoRound TC';
}
.ai{
float:left;
display:block;
width:100%;width: calc(100%-10px);
font-family: 'Chiron GoRound TC';
}
.iah{
cursor:pointer;
margin:0px 0px 10px 0px;
padding:10px;
font-size: 18px;
font-weight: 400;
background:#2980b9;
color:#fff;
width:100%;width: calc(100%-10px);
box-sizing: border-box;
font-family: 'Chiron GoRound TC';
}
.iah span{
display: block;
float: right;
font-size: 25px;
}
.close .aic{
height:0px;
transition:height 1s ease-out;
transform: scaleY(0);
float:left;
display:block;
font-family: 'Chiron GoRound TC';
}
.open .aic{
padding: 20px;
background-color: #f0f1f1;
border: 1px solid #ddd;
width: 100%;width: calc(100%-10px);
margin: 0px 0px 10px 0px;
display:block;
transform: scaleY(1);
transform-origin: top;
transition: transform 0.4s ease;
box-sizing: border-box;
font-family: 'Chiron GoRound TC';
}
.aic li, .aic p {
font-family: 'Chiron GoRound TC';
font-size: 15px;
padding-left: 0px;
margin: 7px 22px;
}
.open .iah{
margin:0px;
border-top-left-radius: 3px;
border-top-right-radius: 3px;
border-bottom-right-radius: 0px;
border-bottom-left-radius: 0px;
background-color: #073e63;
color: #cdd7d8;
font-family: 'Chiron GoRound TC';
}
</style>

<script type="text/javascript">
jQuery( document ).ready( function() {
var accItem = document.getElementsByClassName('ai');
var accHD = document.getElementsByClassName('iah');
for (i = 0; i < accHD.length; i++) {
accHD[i].addEventListener('click', toggleItem, false);}
function toggleItem() {
var itemClass = this.parentNode.className;
for (i = 0; i < accItem.length; i++) {
accItem[i].className = 'ai close';}
if (itemClass == 'ai close') {
this.parentNode.className = 'ai open';
}}})
</script>

<div class="mc"><h2 class="h02">Популярные вопросы</h2><div class="aw"><!-- Популярные вопросы -->

<div class="ai open"><h3 class="iah">Можно ли повредить потолок? Насколько он прочный?<span>+</span></h3>
<div class="aic"><p>Полотно прочное на растяжение, но его можно проколоть или порезать острым предметом (угол полки, удар детским пистолетом с дротиком и т.д.). Однако большинство таких повреждений успешно ремонтируется специалистами без полной замены полотна.</p></div></div>

<div class="ai close"><h3 class="iah">Какие светильники можно использовать?<span>+</span></h3>
<div class="aic"><p>Можно использовать практически любые типы светильников:</p><ul>
<li><span class="use_1">Точечные встраиваемые (споты):</span> Самый популярный вариант. Для них заранее устанавливаются платформы на основном потолке.</li>
<li><span class="use_1">Светодиодная лента (LED):</span> Для скрытой подсветки по периметру (парящий потолок) или внутри многоуровневых конструкций.</li>
<li><span class="use_1">Люстры:</span> Крепятся на специальный крюк или монтажную платформу, заранее установленные на основном потолке. Важно использовать лампы, которые не сильно нагреваются (светодиодные или энергосберегающие).</li></ul></div></div>

<div class="ai close"><h3 class="iah">Что делать, если соседи залили? <span>+</span></h3>
<div class="aic"><ol><li>Немедленно сообщите соседям сверху и управляющей компании.</li>
<li>Не пытайтесь самостоятельно слить воду! Это может привести к разрыву полотна.</li>
<li>Сфотографируйте "пузырь" для доказательств и акта о заливе.</li></ol></div></div>

<div class="ai close"><h3 class="iah">Правда ли, что натяжные потолки вредны для здоровья и "пахнут"?<span>+</span></h3>
<div class="aic"><p>Современные полотна от проверенных производителей (например, MSD, Pongs, Clipso) имеют все необходимые сертификаты (в т.ч. гигиенические) и абсолютно безопасны. Легкий запах, который может появиться после монтажа (из-за нагрева материала), полностью выветривается через 1-3 дня проветривания.</p></div></div>

<div class="ai close"><h3 class="iah"> Вы работаете по предоплате?<span>+</span></h3>
<div class="aic"><p>Нет, расчет производится только после принятия Вами у нас работы</p></div></div>

</div><div class="clean"></div></div><!-- END Популярные вопросы -->
<!-- END Аккордеон -->


<style><!--  Отзывы -->
.cen {display: block; margin: 0 auto;}

.revs {
  column-count:3;
  list-style-type: none;
}

.rev_01 {
  margin-bottom: 8px;
  font-family: Arial, sans-serif;
  font-feature-settings: "liga", "kern";
  border-radius: 16px;
  padding: 15px;
  border: 1px solid #e3e5ed;
  display: inline-block;
}
.r_img1 {
border: #e3e5ed;
  border-radius: 50%;
    box-sizing: border-box;
    height: 40px;
    width: 40px;
    float: left;
}
.r_inf {margin-left: 50px;}
.r_un {
    font-size: 16px;
    margin-bottom: 1px;
    position: relative;
    top: -1px;
        color: #323555;
}
.rda {
    font-size: 13px;
    margin-left: 8px;
    color: #81899a;
}
.rtxt {
    font-size: 16px;
    line-height: 24px;
    padding-left: 48px;
    color: #323555;
    margin-top: 8px;
}
.rimg {
    border-radius: 20px;
    display: block;
    margin-top: 8px;
}
.ya_red {
color: #707070;
display: block;
  margin-left: auto;
  margin-right: auto;
  text-align: center;
}

@media (max-width: 1020px) {.revs { column-count:2;}}
@media (max-width: 690px) {.revs { column-count:1;}}
</style>

<div class="mc"><div class="mid" id="review"></div>
<img src="i/rev/ya1.png" class="cen" alt="Яндекс отзывы">

<ul class="revs">

<li class="rev_01">
<img  class="r_img1" src="i/rev/talyzin-denis.webp" alt="Талызин Денис">
<div class="r_inf"><div class="r_un">Талызин Денис</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">28 ноября 2025</span></div></div>
<div class="rtxt">Отличная работа! Все сделали быстро и без каких либо проблем. Рекомендую!
<a href="i/rev/review_4.webp" data-title="Фото 1 к отзыву Талызин Денис" data-lightbox="rev"><img class="rimg" src="i/rev/review_4_min.webp" alt="Фото 1 к отзыву Талызин Денис"></a>
</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/artem.webp" alt="Артëм">
<div class="r_inf"><div class="r_un">Артëм</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">16 октября 2025</span></div></div>
<div class="rtxt">Сделали отлично работу, Дмитрий и Евгений, исправили косяки за застройщиком,перетянули потолки</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/alexey.webp" alt="Алексей">
<div class="r_inf"><div class="r_un">Алексей</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">13 октября 2025</span></div></div>
<div class="rtxt">Прекрасная работа, грамотные специалисты. Всё по делу и по факту принятия решения, общаться можно без пафоса, очень приятно иметь дело с вами 😊</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/anastasiya.webp" alt="Анастасия">
<div class="r_inf"><div class="r_un">Анастасия</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">10 октября 2025</span></div></div>
<div class="rtxt">Оставили заявку, специалист быстро откликнулся и назначил замер, всё подсказал и озвучили адекватную стоимость без всякой накрутки, на следующий день мастер оперативно выполнил работу, качественно и быстро. Спасибо!</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/alexandr.webp" alt="LazarrAlexandr">
<div class="r_inf"><div class="r_un">LazarrAlexandr</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">10 октября 2025</span></div></div>
<div class="rtxt">Очень понравилась работа. Все очень быстро и качественно. Дальше буду заказывать еще для других комнат</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/vlad.webp" alt="Влад К.">
<div class="r_inf"><div class="r_un">Влад К.</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">09 октября 2025</span></div></div>
<div class="rtxt">Спасибо ребятам за то что сделали натяжной потолок такого уровня,кому не звонишь,так цену ставят космическую, срывают сроки,с ними же все идеально!) спасибо ещё раз
<a href="i/rev/rev_1.webp" data-title="Фото 1 к отзыву Влад К." data-lightbox="rev"><img class="rimg" src="i/rev/rev_1_min.jpg" alt="Фото 1 к отзыву Влад К."></a>
</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/elena.webp" alt="Елена С.">
<div class="r_inf"><div class="r_un">Елена С.</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">02 октября 2025</span></div></div>
<div class="rtxt">Очень качественно, быстро и недорого)) Сделали идеальные потолки в 6 помещениях общей площадью 100 кв. м. за день. Отличные мастера, точные, аккуратные, вежливые, их лозунг - "Без проблем!))". Спасибо им.
<a href="i/rev/rev_2.webp" data-title="Фото 1 к отзыву Елена С." data-lightbox="rev"><img class="rimg" src="i/rev/rev_2_min.jpg" alt="Фото 1 к отзыву Елена С.."></a>
</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/dmitriy.webp" alt="Дмитрий Вольнов">
<div class="r_inf"><div class="r_un">Дмитрий Вольнов</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">02 октября 2025</span></div></div>
<div class="rtxt">Высокое качество, чистота и соблюдение сроков.
<a href="i/rev/rev_3.webp" data-title="Фото 1 к отзыву Дмитрий Вольнов" data-lightbox="rev"><img class="rimg" src="i/rev/rev_3_min.jpg" alt="Фото 1 к отзыву Дмитрий Вольнов"></a>
</div></li>

<li class="rev_01">
<img  class="r_img1" src="i/rev/lada.webp" alt="Лада Е.">
<div class="r_inf"><div class="r_un">Лада Е.</div><div class="rrd"><span class="star_r srv_10"><img class="st" src="i/rev/star10.png" alt="Star rating 10">
</span><span class="rda">26 сентября 2025</span></div></div>
<div class="rtxt">В ванной комнате была постоянная проблема с конденсатом и плесенью на потолке. Решили установить натяжной потолок. Выбрали влагостойкое полотно с сатиновой текстурой. Мастера грамотно организовали вентиляционные зазоры и точечное освещение. Прошло уже полгода — никакой плесени, конденсата, потолок выглядит как новый. Очень практично и эстетично!
</div></li>

</ul>
<a class="ya_red" target="_blank" href="https://yandex.ru/profile/118496546238">Читать отзывы на Яндексе</a>

<div class="clean"></div></div><!-- END  Отзывы -->


<style media="screen">
.cert1 {
width: 40%;
float: left;
}
.cert1 img {
width: 100%;
width: calc(100%-10px);
}
.cert2 {
width: 55%;
float: right;
font-family: 'Chiron GoRound TC';
}
.cert2 ul {padding-top: 30px;}
.cert2 li {
padding: 15px;
font-size: 16px;
list-style-type: none;
text-decoration: none;
color: #000000;
}
.cert2 a {
padding: 0px;
font-size: 17px;
text-decoration: none;
color: #307abf;
}
@media (max-width: 650px) {.cert1   {width: 58%;margin: 0 auto;}.cert2 {width: 98%; width: calc(100%-10px); font-size: 14px;}}
</style>

<div class="mc"><h2 class="h02">Сертификаты</h2><!--  Сертификаты -->
<div class="cert1">
<a href="i/cer2.jpg" data-title="Санитарно-эпидемиологическое заключение" data-lightbox="roadtrip2"><img class="ig2" src="i/cer.png" alt="Санитарно-эпидемиологическое заключение"></a>
<a href="i/cer1.jpg" data-title="Декларация о соответствии" data-lightbox="roadtrip2" alt="Декларация о соответствии"></a>
<a href="i/cer3.jpg" data-title="Сертификат соответствия MSD" data-lightbox="roadtrip2" alt="Сертификат соответствия MSD"></a>
</div>
<div class="cert2"><ul>
<li><a href="i/5.webp" data-title="Сертификат о допустимом уровне запаха" data-lightbox="roadtrip3" alt="Сертификат о допустимом уровне запаха">Сертификат о допустимом уровне запаха</a></li>
<li><a href="i/cer2.jpg" data-title="Санитарно-эпидемиологическое заключение" data-lightbox="roadtrip3">Санитарно-эпидемиологическое заключение</a></li>
<li><a href="i/cer1.jpg" data-title="Декларация о соответствии" data-lightbox="roadtrip3" alt="Декларация о соответствии">Декларация о соответствии</a></li>
<li><a href="i/cer3.jpg" data-title="Сертификат соответствия MSD" data-lightbox="roadtrip3" alt="Сертификат соответствия MSD">Сертификат соответствия MSD</a></li>
<li><a href="i/4.webp" data-title="Центр гигиены и эпидемологии" data-lightbox="roadtrip3" alt="Центр гигиены и эпидемологии">Центр гигиены и эпидемологии</a></li>
<li><a href="i/6.webp" data-title="Гигиеническая характеристика продукции" data-lightbox="roadtrip3" alt="Гигиеническая характеристика продукции">Гигиеническая характеристика продукции</a></li>
</ul></div><div class="clean"></div></div><!-- END Сертификаты -->


<style media="screen">
.pr img {max-width: 100%;}
.npr {border: none;}
.pr_61 {
font-size: 18px;
color: #5C6A77;
font-weight: 600;
padding-bottom: 5px;
display: contents;
}
</style>

<div class="mc">
<div class="mid" id="price"> </div>
<h2 class="h02">Наша команда:</h2>

<div class="pr npr">
<img src="i/menedzher-evgenij.webp" alt="Менеджер Евгений"><h2 class="pr_61">Евгений</h2>
</div>

<div class="pr npr">
<img src="i/montazhnik-leonid.webp" alt="Монтажник Леонид"><h2 class="pr_61">Леонид</h2>
</div>

<div class="pr npr">
<img src="i/menedzher-dmitrij.webp" alt="Менеджер Дмитрий"><h2 class="pr_61">Дмитрий</h2>
</div>

<div class="clean"></div></div> <!-- End Выберите подходящую стоимость потолка -->



<style media="screen">
.f9 { width: 150px; padding: 15px;
}
.form_container {
font-family: 'Chiron GoRound TC';
color: #fff;
}
.mc3 {
width: 100%;
width: calc(100%-10px);
margin: 0 auto;
margin-top: 25px;
max-width: 1450px;
background: #050e0e;
padding-bottom: 50px;
padding-top: 5px;
border-radius: 50px 50px 0px 0px;
background-image: url(i/fbg3.webp);
}
.mc3 h2{color: #fff;}
.in1 {
width: 186px;
padding: 5px;
font-size: 19px;
}
.in2 {
padding: 10px 20px;
font-size: 16px;
background-color: #E54D42;
color: #fff;
border: none;
cursor: pointer;
margin-top: 25px !important;
display: block;
margin: 0 auto;
width: 200px;
font-family: 'Chiron GoRound TC';
}
.l44 {
display: block;
margin: 0 auto;
margin-top: 15px;
font-size: 18px;
}
.fcent {
width: 200px;
margin: 0 auto;
}
.co4, .co5, .co6, .co7 {
text-align: center;
color: #fff;
font-family: 'Chiron GoRound TC';
}
.co3 {
color: #fff;
text-align: center;
text-decoration: none;
font-size: 20px;
display: inline-block;
width: 100%;
width: calc(100%-10px);
margin: 10px;
}
.co4 {
font-size: 22px;
}
.co5 {
margin-bottom: 20px;
margin-top: 30px;
}
.co6 {
font-size: 14px;
color: #bcbcbc;
margin-top: 15px;
margin-bottom: 5px;
}
.co7 {
border-top: 1px solid #21303b;
font-size: 20px;
padding-top: 25px;
margin-top: 20px;
}
</style>

<div class="mc3"><div class="mc"><div class="mid" id="contact"></div><h2 class="h02">Свяжитесь с нами сейчас!</h2><!-- Оставить заявку -->

<h4 class="co4">Успейте приобрести потолок по *скидке -<?php echo "$pr_4"?>%!</h4>
<p class="co6">*Акция продлится до полуночи по Московскому времени</p>
<h5 class="co5">Остались вопросы? Позвоните нам:</h5>
<?php echo "$ph_1_2"; ?>
<?php echo "$ph_2_1" ?>
<p class="co7">Либо оставьте заявку на сайте:</p>

<div class="form_container">
<div id="mssg1"></div>
<div class="fcent">

<form id="form_1" class="form_1">
<label class="l44" for="us_name">Имя: (по желанию): </label>
<input class="in1" type="text" name="us_name"  id="us_name">
<label class="l44" for="us_phone">Телефон: </label>
<input class="in1" type="text" name="us_phone" id="us_phone"><br>
</div>

<input type="hidden" name="form_id" value="Нижняя форма">
<input type="hidden" name="form_town" value="Анапа">
<input type="hidden" class="form_url" name="form_url" value="">

<input type="hidden" class="ym_uid" value="" name="ym_uid">
<input type="hidden" class="ym_d" value="" name="ym_d">
<input type="hidden" class="ym_isad" value="" name="ym_isad">
<input type="hidden" class="ym_visorc" value="" name="ym_visorc">
<input type="hidden" class="ga_ga" value="" name="ga_ga">
<input type="hidden" class="ga_2" value="" name="ga_2">

<input class="in2" type="submit" name="send" value="Оставить заявку">
<div class="soc_med">
<p class="co6">Написать:</p>
<a class="soc" target="_blank" href="https://wa.me/+79539870093?text=Здравствуйте,%20интересует%20монтаж%20натяжного%20потолка."><img src="i/whatsapp.png" alt="whatsapp"></a>
<a class="soc" target="_blank" href="https://t.me/QQoopss?text=Здравствуйте,%20интересует%20монтаж%20натяжного%20потолка."><img src="i/tektgram.png" alt="tektgram"></a>
<p class="co6">Copyright 2009г</p>
</div></div></form>

<!-- <a class="ya_red" target="_blank" href="politic.htm">Политика конфидециальности</a> -->

</div><div class="clean"></div></div><!-- END Оставить заявку -->

<!-- MENU -->
<style>
/* Затемнение фона */
.overlay {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background: rgba(0, 0, 0, 0.5);
opacity: 0;
visibility: hidden;
transition: all 0.3s ease;
z-index: 999;
}
.overlay.active {
opacity: 1;
visibility: visible;
}
/* Само меню */
.sidebar-menu {
box-sizing: border-box;
position: fixed;
top: 50px;
right: -300px;
width: 300px;
height: 100%;
background: #fff;
box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
transition: right 0.3s ease;
z-index: 1001;
padding: 60px 20px 20px;
overflow-y: auto;
}
.sidebar-menu.active {
right: 0;
}
/* Стили навигации */
.menu-nav {
list-style: none;
}
.menu-nav li {
margin-bottom: 10px;
}
.menu-nav a {
display: block;
padding: 12px 15px;
color: #333;
text-decoration: none;
border-radius: 5px;
transition: background 0.3s ease;
font-size: 16px;
}
.menu-nav a:hover {
background: #f0f0f0;
}
/* Кнопка закрытия в меню */
.close-menu {
position: absolute;
top: 15px;
right: 15px;
background: none;
border: none;
font-size: 24px;
cursor: pointer;
color: #666;
padding: 5px;
}
.close-menu:hover {
color: #333;
}
.soc_med {
width: 80px;
padding-top: 35px;
display: block;
margin: 0 auto;
}
.soc {
display: block;
float: left;
padding: 5px 8px;
}
    </style>
</head>
<body>



<!-- Затемнение фона -->
<div class="overlay" id="overlay"></div>

<!-- Выдвижное меню -->
<nav class="sidebar-menu" id="sidebarMenu">
<button class="close-menu" id="closeMenu">×</button>

<ul class="menu-nav">
<li><a href="#price" class="menu-link">Цены</a></li>
<li><a href="#calc" class="menu-link">Калькулятор</a></li>
<li><a href="#photo" class="menu-link">Фото</a></li>
<li><a href="#review" class="menu-link">Отзывы</a></li>
<li><a href="#contact" class="menu-link">Связь</a></li>
</ul>
</nav>



<script>
// Элементы DOM
const menuToggle = document.getElementById('menuToggle');
const sidebarMenu = document.getElementById('sidebarMenu');
const overlay = document.getElementById('overlay');
const closeMenu = document.getElementById('closeMenu');
const menuLinks = document.querySelectorAll('.menu-link');

// Функция открытия меню
function openMenu() {
sidebarMenu.classList.add('active');
overlay.classList.add('active');
document.body.style.overflow = 'hidden'; // Блокируем скролл страницы
}

// Функция закрытия меню
function closeMenuFunc() {
sidebarMenu.classList.remove('active');
overlay.classList.remove('active');
document.body.style.overflow = ''; // Разблокируем скролл страницы
}

// Обработчики событий
menuToggle.addEventListener('click', openMenu);
closeMenu.addEventListener('click', closeMenuFunc);
overlay.addEventListener('click', closeMenuFunc);

// Обработчик для якорных ссылок
menuLinks.forEach(link => {
link.addEventListener('click', function(e) {
e.preventDefault();

const targetId = this.getAttribute('href');
const targetElement = document.querySelector(targetId);

if (targetElement) {
// Закрываем меню
closeMenuFunc();

// Плавная прокрутка к якорю
setTimeout(() => {
targetElement.scrollIntoView({
behavior: 'smooth',
block: 'start'
});
}, 300); // Задержка для анимации закрытия меню
}
});
});

// Закрытие меню при нажатии Escape
document.addEventListener('keydown', function(e) {
if (e.key === 'Escape') {
closeMenuFunc();
}
});
</script>
<!-- END MENU -->














<!-- Modal window -->
<style>
.pop-header {
background-color: #E54D42;
width: 100%;
width: calc(100%+40px);
color: #fff;
font-size: 17px;
padding: 12px 20px;
}
.pop, .pop2 {
width: 60%;
margin: 0 auto;}
.popup-fade, .popup-fade2 {
display: none;
}
.popup-fade:before, .popup-fade2:before {
content: '';
background: #000;
position: fixed;
left: 0;
top: 0;
width: 100%;
width: calc(100%-10px);
height: 100%;
opacity: 0.7;
z-index: 9999;
backdrop-filter: blur(5px);
}
.popup, .popup2 {
position: fixed;
text-align: left;
font-family: 'Chiron GoRound TC';
top: 20%;
left: 50%;
padding: 0px;
width: 240px;
margin-left: -125px;
background: #fff;
border: 2px solid #E54D42;
border-radius: 15px;
z-index: 99999;
opacity: 1;
}
.popup_msg {padding: 20px;width: 200px;}
.popup-close, .popup-close2 {
font-family: monospace;
font-size: 22px;
position: absolute;
top: 10px;
right: 10px;
text-decoration: none;
color: #fff;
}
.ph_num, .ph_num2 {font-weight: 600}
.popup-open, .popup-open2{ display: none;}
.l444 {font-size: 15px} 
.int3 {
font-size: 15px;
margin: 25px 0px 0px 0px;
padding: 10px 36px
}
.load-s {
display: none;
margin-left: auto;
margin-right: auto;
}
</style>

<a class="popup-open" href="#"></a>
<div class="pop"></div>
<div class="popup-fade">
<div class="popup">
<div class="pop-header">Оставить заявку<a class="popup-close" href="#">X</a></div>

<div class="popup_msg">
<div class="msg1">
<form id="form_2" class="form_1">
<label class="l44 l444" for="us_name">Имя: (по желанию): </label>
<input class="in1" type="text" name="us_name" id="us_name">
<label class="l44 l444" for="us_phone">Телефон: </label>
<input class="in1" type="text" name="us_phone" id="us_phone"> <br>
<input type="hidden" name="form_id" value="Верх форма">
<input type="hidden" name="form_town" value="Анапа">
<input type="hidden" class="form_url" name="form_url" value="">
<input type="hidden" class="ym_uid" value="" name="ym_uid">
<input type="hidden" class="ym_d" value="" name="ym_d">
<input type="hidden" class="ym_isad" value="" name="ym_isad">
<input type="hidden" class="ym_visorc" value="" name="ym_visorc">
<input type="hidden" class="ga_ga" value="" name="ga_ga">
<input type="hidden" class="ga_2" value="" name="ga_2">
<img src="i/loading-spinner.gif" alt="Загрузка" class="load-s">
<input class="b1 int3" type="submit" name="send" value="Оставить заявку"></form>
</div></div></div></div>

<script type="text/javascript">
function getCookie(name) {
// Добавляем '=' для поиска только полного имени cookie
const nameEQ = name + "=";
// Разбиваем строку document.cookie на массив отдельных куки
const ca = document.cookie.split(';');
for(let i = 0; i < ca.length; i++) {
let c = ca[i];
// Удаляем пробельные символы в начале
while (c.charAt(0) === ' ') {
c = c.substring(1, c.length);
}
// Если найдено совпадение, возвращаем значение
if (c.indexOf(nameEQ) === 0) {
return c.substring(nameEQ.length, c.length);
}}
return null; // Возвращаем null, если cookie не найден
}
// Выведет значение cookie "sessionKey"
var ym_uid = getCookie('_ym_uid');
var ym_d = getCookie('_ym_d');
var ym_isad = getCookie('_ym_isad');
var ym_visorc = getCookie('_ym_visorc');
var ga_ga = getCookie('_ga');
var ga_2 = getCookie('_ga_V06NM0KVB3');
var ga_3 = getCookie('_gid');
var currentUrl = $(location).attr('href');
$(".form_url").val(currentUrl);
$(".ym_uid").val(ym_uid);
$(".ym_d").val(ym_d);
$(".ym_isad").val(ym_isad);
$(".ym_visorc").val(ym_visorc);
$(".ga_ga").val(ga_ga);
$(".ga_2").val(ga_2);

// Нижняя форма

$(".form_1, .form_2").on("submit", function(){
$.ajax({
url: 'handler.php',
method: 'post',
dataType: 'html',
data: $(this).serialize(),
beforeSend: function() {

$('.pop-header').html('Заявка отправляется<a class="popup-close" href="#">X</a>');
$('.msg1').html('<img src="i/loading-spinner.gif" alt="Загрузка" class="load-s" id="load-s1">');
$("#load-s1").show();
},
success: function(data){
$('.pop-header').html('Заявка отправлена<a class="popup-close" href="#">X</a>');
$('.popup-open').trigger('click');
$('.msg1').html('Мы свяжемся с вами в ближайшее время по телефону ' + data + '<br/>Будьте на связи!');
$('#message').html(data);
}});
return false;
});



$(".form_3").on("submit", function(){
$.ajax({
url: 'handler.php',
method: 'post',
dataType: 'html',
data: $(this).serialize(),
beforeSend: function() {
$('.msg1').html('<img src="i/loading-spinner.gif" alt="Загрузка" class="load-s">');
},
success: function(data){
$('.iimg').trigger('click');
$('.popup-open').trigger('click');
$('.msg1').html('Мы свяжемся с вами в ближайшее время по телефону ' + data + '<br/>Будьте на связи!');
$('#message').html(data);
}});
return false;
});

// Modal window
$(document).ready(function($) {
$('.popup-open').click(function() {
$('.popup-fade').fadeIn();
return false;});
$('.popup-close').click(function() {
$(this).parents('.popup-fade').fadeOut();
return false;});
$(document).keydown(function(e) {
if (e.keyCode === 27) {
e.stopPropagation();
$('.popup-fade').fadeOut();}});
$('.popup-fade').click(function(e) {
if ($(e.target).closest('.popup').length == 0) {
$(this).fadeOut();}});});
// modal window 2
$(document).ready(function($) {
$('.popup-open2').click(function() {
$('.popup-fade2').fadeIn();
return false;});
$('.popup-close2').click(function() {
$(this).parents('.popup-fade2').fadeOut();
return false;});
$(document).keydown(function(e) {
if (e.keyCode === 27) {
e.stopPropagation();
$('.popup-fade2').fadeOut();}});
$('.popup-fade2').click(function(e) {
if ($(e.target).closest('.popup2').length == 0) {
$(this).fadeOut();}});});
// End Modal window
$('.b1').click(function() {
$('.popup-open').trigger('click');
});

</script></body></html>
