<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Сотрудничество");
?><h2 class="not-padding">
ДИЛЕРАМ<br>
 </h2>
<h3>Приглашаем к сотрудничеству дилеров!</h3>
<p>
	 МЫ растущая производственная компания, рады сотрудничеству &nbsp;и готовы предоставлять нашим партнерам самые выгодные условия. Высокое качество реализуемой продукции и индивидуальный подход - залог крепких долгосрочных партнерских отношений.<br>
</p>
<h2>ПОСТАВЩИКАМ</h2>
<h3>
Мы всегда рады новым поставщикам! </h3>
<p>
	 В настоящее время в компании существует уже сложившаяся система поставщиков по сырью и комплектующим, со многими из которых мы работаем на протяжении многих лет. Но мы готовы рассматривать предложения о сотрудничестве, если новые потенциальные поставщики могут предложить взаимовыгодные условия.
</p>
<?$APPLICATION->IncludeComponent(
	"intec.universe:main.form",
	"widget-forms",
	Array(
		"BACKGROUND_COLOR" => "",
		"BACKGROUND_IMAGE" => "",
		"CACHE_TIME" => "0",
		"CACHE_TYPE" => "A",
		"COMPONENT_TEMPLATE" => "template.5",
		"CONSENT" => "",
		"DESCRIPTION_SHOW" => "N",
		"FORM_BUTTON" => "Оставить заявку",
		"FORM_ID" => "12",
		"FORM_NAME" => "",
		"ID" => "6",
		"IMAGE_SHOW" => "N",
		"LAZYLOAD_USE" => "N",
		"NAME" => "",
		"SETTINGS_USE" => "N",
		"TEMPLATE" => "template.1",
		"TEXT_COLOR" => "",
		"TITLE" => "Заполните форму, и наш менеджер свяжется с Вами в ближайшее время."
	)
);?><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>