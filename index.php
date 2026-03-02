<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("lesa");
?>
<div class="slider">
        <div>
          <img src="<?=SITE_TEMPLATE_PATH?>/img/slide-1.png" />
          <div class="container">
            <div class="text-wrap upper">
              <h2>профессиональные строительные леса</h2>
              <h1 class="black">аренда и продажа</h1>
            </div>
          </div>
        </div>
        <div>
          <img src="<?=SITE_TEMPLATE_PATH?>/img/slide-2.png" />
          <div class="container">
            <div class="text-wrap upper">
              <h2>строительные леса б/у</h2>
              <h1>быстро. качественно.</h1>
            </div>
          </div>
        </div>
        <div>
          <img src="<?=SITE_TEMPLATE_PATH?>/img/slide-3.png" />
          <div class="container">
            <div class="text-wrap upper third">
              <h2>аренда строительных лесов</h2>
              <h1>аренда вышки туры</h1>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="page-content">
          <div class="sidebar-left upper">
            <ul>
              <li><a href="#">аренда<br>строительных лесов</a></li>
              <li class="active"><a href="#">продажа<br>строительных лесов</a></li>
              <li><a href="#">леса<br>строительные б/у</a></li>
              <li><a href="#">аренда вышки туры</a></li>
            </ul>
          </div>
          <div class="content-wrapper">
            <?$APPLICATION->IncludeComponent("bitrix:news.detail", "main-page-seo-content", Array(
	"IBLOCK_TYPE" => "content",	// Тип информационного блока (используется только для проверки)
		"IBLOCK_ID" => "5",	// Код информационного блока
		"ELEMENT_ID" => "33",	// ID новости
		"FIELD_CODE" => array(	// Поля
			0 => "NAME",
			1 => "DETAIL_TEXT",
		),
		"PROPERTY_CODE" => "",	// Свойства
		"DISPLAY_PANEL" => "N",
		"SET_TITLE" => "N",	// Устанавливать заголовок страницы
		"CACHE_TYPE" => "A",	// Тип кеширования
		"CACHE_TIME" => "3600",	// Время кеширования (сек.)
	),
	false
);?>

          </div>
          <div class="clearfix"></div>
        </div>
      </div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
