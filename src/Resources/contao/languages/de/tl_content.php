<?php

// Lade unsere eigene Domain (nur falls in manchen Setups nicht schon geladen)
\Contao\System::loadLanguageFile('tl_imagemask');

// RSCE-Feldlabel-Keys auf unsere Texte referenzieren
$GLOBALS['TL_LANG']['tl_content']['rsce_field_image']         = &$GLOBALS['TL_LANG']['tl_imagemask']['image'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_maskSvg']       = &$GLOBALS['TL_LANG']['tl_imagemask']['maskSvg'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_brush']         = &$GLOBALS['TL_LANG']['tl_imagemask']['brush'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_bgSize']        = &$GLOBALS['TL_LANG']['tl_imagemask']['bgSize'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_bgPosition']    = &$GLOBALS['TL_LANG']['tl_imagemask']['bgPosition'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_maskSync']      = &$GLOBALS['TL_LANG']['tl_imagemask']['maskSync'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_maskSize']      = &$GLOBALS['TL_LANG']['tl_imagemask']['maskSize'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_ratio']         = &$GLOBALS['TL_LANG']['tl_imagemask']['ratio'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_minHeight']     = &$GLOBALS['TL_LANG']['tl_imagemask']['minHeight'];
$GLOBALS['TL_LANG']['tl_content']['rsce_field_customClasses'] = &$GLOBALS['TL_LANG']['tl_imagemask']['customClasses'];
