<?php

if (!function_exists('qucreative_view_placeholder_bg_css')) {
  /**
   * CSS that shows the background placeholder (`.main-bg-con--placeholder` in header.php) in the
   * page's background colour when the background is a plain colour, so the first paint has that
   * colour instead of the body colour until the script builds its background layer
   * (docs/page-load-and-preloader.md in wpqucreative).
   *
   * Above 1000px only: at phone widths the script's layer shows `.main-bg-div`, which draws images
   * only, so the body colour is what phones show in the end, and painting the colour there would
   * add a flash instead of removing one.
   *
   * @param string $imagesArr the background list as handed to the script (`images_arr`), e.g. "'#ffffff'" or "'https://…/a.jpg','https://…/b.jpg'"
   * @return string a CSS rule, or '' when the background is an image, a slideshow or unknown
   */
  function qucreative_view_placeholder_bg_css($imagesArr) {
    if (!is_string($imagesArr) || !preg_match("/^'(#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8}))'$/", trim($imagesArr), $match)) {
      return '';
    }

    return '@media (min-width: 1001px) { .main-bg-con.main-bg-con--placeholder { display: block; opacity: 1; background-color: ' . $match[1] . '; } }';
  }
}
