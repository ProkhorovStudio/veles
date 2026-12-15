<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$component = new CustomPersonalSectionComponent();
$component->initComponent('custom:personal.section');
$component->includeComponentTemplate();