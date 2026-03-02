<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?php
use Bitrix\Main\Application;
use Bitrix\Main\Context;

$request = Context::getCurrent()->getRequest();
$curPage = $request->getRequestUri();

$isMainPage = ($curPage == '/' || $curPage == '/index.php' || $curPage == '');

$pageClass = $isMainPage ? 'page' : 'page inner';
?>
<!DOCTYPE html>
<html lang="<?=LANGUAGE_ID?>">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?php $APPLICATION->showTitle() ?></title>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

      <?php
        use Bitrix\Main\Page\Asset;

        $asset = Asset::getInstance();

        $asset->addCss(SITE_TEMPLATE_PATH . "/assets/stylesheets/bootstrap.min.css");
        $asset->addCss(SITE_TEMPLATE_PATH . "/assets/stylesheets/screen.css");
        $asset->addCss(SITE_TEMPLATE_PATH . "/slick/slick.css");

        $asset->addString('<!--[if IE]><link href="' . SITE_TEMPLATE_PATH . '/assets/stylesheets/ie.css" media="screen, projection" rel="stylesheet" type="text/css" /><![endif]-->');

        $asset->addJs("https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js");

        $asset->addJs(SITE_TEMPLATE_PATH . "/js/bootstrap.min.js");
        $asset->addJs(SITE_TEMPLATE_PATH . "/slick/slick.min.js");
        $asset->addJs(SITE_TEMPLATE_PATH . "/js/main.js");
        ?>

    <?php $APPLICATION->showHead() ?>
  </head>
  <body>
    <div id="panel">
      <?php $APPLICATION->showPanel() ?>
    </div>
    <div class="page">
      <div class="<?=$pageClass?>">
          <?=$isMainPage ? '' : '<img src="' . SITE_TEMPLATE_PATH . '/img/page-1-banner.png" class="banner" />'?>
      </div>
      <header>
        <div class="container">
          <div class="row">
            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10 no-padding contacts-column">
              <div class="contact-content">
<div class="contacts-wrap address">
  <?
$APPLICATION->IncludeFile(
	SITE_DIR."include/address.php",
	Array(),
	Array("MODE"=>"html")
);
?>
</div>

<div class="contacts-wrap mail">
<?
$APPLICATION->IncludeFile(
	SITE_DIR."include/email.php",
	Array(),
	Array("MODE"=>"html")
);
?>
</div>

<div class="contacts-wrap phone">
  <?
    $APPLICATION->IncludeFile(
      SITE_DIR."include/phone.php",
      Array(),
      Array("MODE"=>"html")
    );
    ?>
  </div>
</div>
            </div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 no-padding call-column">
              <a href="#" class="call upper">заказать звонок</a>
            </div>
          </div>
          <div class="row">
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 no-padding"><div class="logo">ЛЕСА<span>. 71</span></div></div>
            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10 no-padding">
                             <menu>
              <?$APPLICATION->IncludeComponent("bitrix:menu", "horizontal_multilevel", array(
	"ROOT_MENU_TYPE" => "top",
	"MAX_LEVEL" => "2",
	"CHILD_MENU_TYPE" => "left",
	"USE_EXT" => "Y",
	"MENU_CACHE_TYPE" => "A",
	"MENU_CACHE_TIME" => "36000000",
	"MENU_CACHE_USE_GROUPS" => "Y",
	"MENU_CACHE_GET_VARS" => ""
	),
	false,
	array(
	"ACTIVE_COMPONENT" => "Y"
	)
);?>
 </menu>
            </div>
          </div>
        </div>
      </header>
<?php if (!$isMainPage): ?>
      <div class="breadcrumbs">
        <div class="container">
         <?$APPLICATION->IncludeComponent(
            "bitrix:breadcrumb",
            "template1",
            array(
                "PATH" => "",
                "SITE_ID" => "s1",
                "START_FROM" => "0"
            ),
            false
        );?>

        </div>
      </div>
       <div class="container">
        <div class="page-content inner">
          <div class="sidebar-left">
                      <?$APPLICATION->IncludeComponent("bitrix:menu", "left", array(
            "ROOT_MENU_TYPE" => "left",
            "MENU_CACHE_TYPE" => "A",
            "MENU_CACHE_TIME" => "36000000",
            "MENU_CACHE_USE_GROUPS" => "Y",
            "MENU_CACHE_GET_VARS" => array(
            ),
            "MAX_LEVEL" => "1",
            "CHILD_MENU_TYPE" => "left",
            "USE_EXT" => "Y",
            "ALLOW_MULTI_SELECT" => "N"
            ),
            false,
            array(
              "ACTIVE_COMPONENT" => "Y"
            )
          );?>
          </div>
      <?endif;?>
