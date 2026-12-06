<?php
if (!defined('ABSPATH')) exit;

/**
 * Pure helpers for the widget <script> tag. No hooks, no globals — this file
 * is loaded by the PHPUnit suite without WordPress, so keep it to functions
 * that depend on nothing but esc_attr().
 */

/**
 * Languages the widget can load, keyed by the exact code the widget's
 * LANGUAGE_FILE_MAP accepts (case-sensitive: "pt-BR", "zh-Hant").
 */
function webability_acwg_languages() {
  return [
    'auto'    => 'Auto-detect',
    'en'      => 'English',
    'ar'      => 'Arabic',
    'bg'      => 'Bulgarian',
    'bn'      => 'Bengali',
    'ca'      => 'Catalan',
    'zh'      => 'Chinese (Simplified)',
    'zh-Hant' => 'Chinese (Traditional)',
    'hr'      => 'Croatian',
    'cs'      => 'Czech',
    'nl'      => 'Dutch',
    'fi'      => 'Finnish',
    'fr'      => 'French',
    'ka'      => 'Georgian',
    'de'      => 'German',
    'el'      => 'Greek',
    'he'      => 'Hebrew',
    'hi'      => 'Hindi',
    'hu'      => 'Hungarian',
    'is'      => 'Icelandic',
    'id'      => 'Indonesian',
    'it'      => 'Italian',
    'ja'      => 'Japanese',
    'ko'      => 'Korean',
    'lv'      => 'Latvian',
    'lt'      => 'Lithuanian',
    'ms'      => 'Malay',
    'no'      => 'Norwegian',
    'fa'      => 'Persian',
    'pl'      => 'Polish',
    'pt'      => 'Portuguese',
    'pt-BR'   => 'Portuguese (Brazil)',
    'ro'      => 'Romanian',
    'ru'      => 'Russian',
    'sr'      => 'Serbian',
    'sk'      => 'Slovak',
    'es'      => 'Spanish',
    'sv'      => 'Swedish',
    'ta'      => 'Tamil',
    'th'      => 'Thai',
    'tr'      => 'Turkish',
    'uk'      => 'Ukrainian',
    'vi'      => 'Vietnamese',
  ];
}

/**
 * Whitelist for the "Load timing" option (data-asw-init). The widget accepts
 * exactly these three values; "immediate" is the default and is expressed by
 * omitting the attribute.
 */
function webability_acwg_init_modes() {
  return ['immediate', 'idle', 'interaction'];
}

/**
 * Sanitize a submitted init mode: anything not in the whitelist becomes
 * "immediate".
 */
function webability_acwg_sanitize_init_mode($value) {
  return is_string($value) && in_array($value, webability_acwg_init_modes(), true) ? $value : 'immediate';
}

/**
 * Build the data-asw-* attribute string that is spliced into the widget
 * script tag (the returned string starts with a space and ends with " defer").
 */
function webability_acwg_widget_script_attrs(array $o) {
  $position = esc_attr(isset($o['position']) ? $o['position'] : 'bottom-right');
  $offset_x = isset($o['offset_x']) ? $o['offset_x'] : 15;
  $offset_y = isset($o['offset_y']) ? $o['offset_y'] : 15;
  $offset = esc_attr($offset_x . ',' . $offset_y);
  $lang = esc_attr(isset($o['language']) ? $o['language'] : 'en');
  $size_raw = isset($o['trigger_size']) ? $o['trigger_size'] : 'medium';
  $icon_type_raw = isset($o['icon_type']) ? $o['icon_type'] : 'm-full';

  // The widget reads launcher size from the size prefix on data-asw-icon-type
  // (s-full, m-full, l-full, etc.) — not from data-asw-size. Sync the user's
  // Trigger Size selection into the icon-type prefix so the dropdown actually
  // resizes the launcher. "hidden" (custom trigger) is not a sized icon: the
  // widget's parseIconType knows only "hidden" and s|m|l-(full|compact), so
  // any prefix there yields an unknown value and the launcher stays visible.
  if ($icon_type_raw === 'hidden') {
    $icon_type_synced = 'hidden';
  } else {
    $size_prefix_map = ['small' => 's', 'medium' => 'm', 'large' => 'l'];
    $size_prefix = isset($size_prefix_map[$size_raw]) ? $size_prefix_map[$size_raw] : 'm';
    // Replace the leading prefix on icon-type if it already has one (s-/m-/l-);
    // otherwise prepend the size prefix.
    if (preg_match('/^[sml]-/', $icon_type_raw)) {
      $icon_type_synced = $size_prefix . substr($icon_type_raw, 1);
    } else {
      $icon_type_synced = $size_prefix . '-' . $icon_type_raw;
    }
  }
  $icon_type = esc_attr($icon_type_synced);

  // Load timing. "immediate" is the default and is expressed by omitting the
  // attribute, so sites that never touched the option keep their exact tag.
  // Hidden icon (custom trigger) always loads immediately: the customer's
  // own button opens the widget, and it does not exist before init.
  $init_mode = isset($o['init_mode']) ? webability_acwg_sanitize_init_mode($o['init_mode']) : 'immediate';
  if ($icon_type_raw === 'hidden') {
    $init_mode = 'immediate';
  }
  $init_attr = $init_mode === 'immediate' ? '' : ' data-asw-init="' . esc_attr($init_mode) . '"';

  return ' data-asw-lang="' . $lang . '"'
       . ' data-asw-position="' . $position . '"'
       . ' data-asw-offset="' . $offset . '"'
       . ' data-asw-icon-type="' . $icon_type . '"'
       . $init_attr
       . ' data-no-optimize="1"'
       . ' defer';
}
