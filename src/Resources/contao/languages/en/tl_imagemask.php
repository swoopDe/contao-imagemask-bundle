<?php

$GLOBALS['TL_LANG']['tl_imagemask']['label']         = ['Image with Mask', 'Image with mask (SVG, PNG, WebP)'];
$GLOBALS['TL_LANG']['tl_imagemask']['image']         = ['Image', 'The visible image to be masked.'];
$GLOBALS['TL_LANG']['tl_imagemask']['maskSvg']       = ['Custom mask (SVG, PNG, WebP)', 'Optional. Your own file used as CSS mask. PNG and WebP need transparency. Takes precedence over the brush.'];
$GLOBALS['TL_LANG']['tl_imagemask']['brush']         = ['Brush', 'Bundled mask. Only used if no custom mask is selected.'];
$GLOBALS['TL_LANG']['tl_imagemask']['bgSize']        = ['Image scale', 'background-size'];
$GLOBALS['TL_LANG']['tl_imagemask']['bgPosition']    = ['Image position', 'background-position'];
$GLOBALS['TL_LANG']['tl_imagemask']['maskSync']      = ['Sync mask with image', 'Scale/position the mask like the image.'];
$GLOBALS['TL_LANG']['tl_imagemask']['maskSize']      = ['Mask size', 'Only if not synced.'];
$GLOBALS['TL_LANG']['tl_imagemask']['ratio']         = ['Aspect ratio', 'e.g. 16/9 or 1/1. Attention: Either the Aspect ratio or the Min height MUST be set.'];
$GLOBALS['TL_LANG']['tl_imagemask']['minHeight']     = ['Min. height', 'e.g. 240px (without aspect ratio).  Attention: Either the Aspect ratio or the Min height MUST be set.'];
$GLOBALS['TL_LANG']['tl_imagemask']['customClasses'] = ['Additional classes', 'Optional wrapper classes'];

// Brush-Auswahl
$GLOBALS['TL_LANG']['tl_imagemask']['brushNone'] = 'No brush';
$GLOBALS['TL_LANG']['tl_imagemask']['brushEmpty'] = 'No brushes available.';
$GLOBALS['TL_LANG']['tl_imagemask']['brushInvalid'] = 'The selected brush does not exist.';
$GLOBALS['TL_LANG']['tl_imagemask']['brushRequired'] = 'Please select a brush or a custom mask.';
$GLOBALS['TL_LANG']['tl_imagemask']['brushGroups'] = ['black' => 'Black', 'white' => 'White'];
$GLOBALS['TL_LANG']['tl_imagemask']['brushSize'] = 'Size';
$GLOBALS['TL_LANG']['tl_imagemask']['brushMode'] = 'Mode';
$GLOBALS['TL_LANG']['tl_imagemask']['brushModeNormal'] = 'Normal';
$GLOBALS['TL_LANG']['tl_imagemask']['brushModeInvert'] = 'Inverted';
$GLOBALS['TL_LANG']['tl_imagemask']['brushToggle'] = 'Select bundled brush';
