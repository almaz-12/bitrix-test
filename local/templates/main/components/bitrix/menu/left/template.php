<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<ul class="upper">

<?
foreach($arResult as $arItem):
    $activeClass = $arItem["SELECTED"] ? ' class="active"' : '';
?>
    <li<?=$activeClass?>>
        <a href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a>
    </li>
<?endforeach;?>

</ul>
<?endif;?>
