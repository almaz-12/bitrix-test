<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
?>
<?php if (!$isMainPage): ?>
</div>
</div>
<?endif;?>
 <div class="areas-of-use">
  <?php if ($isMainPage): ?>
        <div class="container">
          <h1>Области применения</h1>
          <div class="row">
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 constraction red"><i></i><a href="#">Строительство</a></div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 rails"><i></i><a href="#">Железные дороги</a></div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 aviation red"><i></i><a href="#">Авиация</a></div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 industrial"><i></i><a href="#">Промышленные объекты</a></div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 shipbuilding red"><i></i><a href="#">Кораблестроение</a></div>
            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 highway"><i></i><a href="#">Авто дороги</a></div>
          </div>
        </div>
        <?endif;?>

        <footer>
          <div class="container">
            <div class="row">
              <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2 no-padding"><div class="logo">ЛЕСА<span>. 71</span></div></div>
              <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10 no-padding">
                <menu>
                  <ul>
                    <li><a href="#">Главная</a></li>
                    <li><a href="#">О компании</a></li>
                    <li class="active"><a href="#">Услуги и цены</a></li>
                    <li><a href="#">Фотогалерея</a></li>
                    <li><a href="#">Контакты</a></li>
                  </ul>
                </menu>
              </div>
            </div>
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
          </div>
        </footer>
      </div>
    </div>
    <script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
    <script type="text/javascript">
      ymaps.ready(init);
      function init() {
          var map = new ymaps.Map("map", {
              center: [54.209107, 37.620142],
              zoom: 15,
              controls: ['largeMapDefaultSet']
          });
          var placemark = new ymaps.Placemark([54.209107, 37.620142], {
              balloonContentBody: 'г. Тула, ул. Октябрьская, 30',
              placemarkName: 'корпус 6, офис 407'
          });
          map.geoObjects.add(placemark);
      }
    </script>
<?php

$APPLICATION->IncludeComponent("bitrix:main.include", "", array(
    "AREA_FILE_SHOW" => "file",
    "PATH" => SITE_DIR . "include/cookie_notice.php",
    "EDIT_TEMPLATE" => ""
));
$APPLICATION->IncludeComponent("bitrix:main.include", "", array(
    "AREA_FILE_SHOW" => "file",
    "PATH" => SITE_DIR . "include/popup_callback.php",
    "EDIT_TEMPLATE" => ""
));?>
?>

  </body>
</html>
