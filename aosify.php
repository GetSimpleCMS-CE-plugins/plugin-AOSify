<?php
 

if(!defined('IN_GS')) { die('you cannot load this page directly.'); }

define('AOSIFY_ID', 'aosify');
define('AOSIFY_FILE', GSDATAOTHERPATH . 'aosify.xml');
define('AOSIFY_URL', $SITEURL . 'plugins/' . AOSIFY_ID . '/');

function aosify_animation_choices() {
  return array(
    'none' => '--- None (no animation) ---',
    
    // Fade
    'fade' => 'fade',
    'fade-up' => 'fade-up',
    'fade-down' => 'fade-down',
    'fade-left' => 'fade-left',
    'fade-right' => 'fade-right',
    'fade-up-right' => 'fade-up-right',
    'fade-up-left' => 'fade-up-left',
    'fade-down-right' => 'fade-down-right',
    'fade-down-left' => 'fade-down-left',

    // Flip
    'flip-up' => 'flip-up',
    'flip-down' => 'flip-down',
    'flip-left' => 'flip-left',
    'flip-right' => 'flip-right',

    // Slide
    'slide-up' => 'slide-up',
    'slide-down' => 'slide-down',
    'slide-left' => 'slide-left',
    'slide-right' => 'slide-right',

    // Zoom
    'zoom-in' => 'zoom-in',
    'zoom-in-up' => 'zoom-in-up',
    'zoom-in-down' => 'zoom-in-down',
    'zoom-in-left' => 'zoom-in-left',
    'zoom-in-right' => 'zoom-in-right',
    'zoom-out' => 'zoom-out',
    'zoom-out-up' => 'zoom-out-up',
    'zoom-out-down' => 'zoom-out-down',
    'zoom-out-left' => 'zoom-out-left',
    'zoom-out-right' => 'zoom-out-right'
  );
}

function aosify_defaults() {
  return array(
    'enabled'  => '1',
    'load_cdn' => '1',
    'cdn_css'  => 'https://unpkg.com/aos@2.3.1/dist/aos.css',
    'cdn_js'   => 'https://unpkg.com/aos@2.3.1/dist/aos.js',

    'animate_headings' => '1',
    'animate_p'        => '1',
    'animate_lists'    => '1',
    'animate_images'   => '1',
    'animate_links'    => '0',

    'aos_headings' => 'fade-up',
    'aos_p'        => 'fade-up',
    'aos_lists'    => 'fade-left',
    'aos_images'   => 'zoom-in',
    'aos_links'    => 'fade-up',

    'duration' => '800',
    'offset'   => '120',
    'delay'    => '0',
    'easing'   => 'ease',
    'once'     => '1',

    'disable_mobile' => '0',
    'mobile_width'   => '768',

    'exclude_selector' => '.no-aos,[data-no-aos="1"]'
  );
}

function aosify_get_opts() {
  $defaults = aosify_defaults();
  
  if (!file_exists(AOSIFY_FILE)) {
    return $defaults;
  }

  $xml = @simplexml_load_file(AOSIFY_FILE);
  if($xml === false) {
    return $defaults;
  }
  
  $saved = array();
  foreach ($xml->children() as $item) {
    $saved[(string)$item->getName()] = (string)$item;
  }
  
  return array_merge($defaults, $saved);
}

function aosify_save_opts($opts) {
  $xml = new SimpleXMLElement('<aosify></aosify>');
  
  foreach ($opts as $key => $value) {
    $xml->addChild($key, htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
  }
  
  $dom = new DOMDocument('1.0', 'UTF-8');
  $dom->preserveWhiteSpace = false;
  $dom->formatOutput = true;
  $dom->loadXML($xml->asXML());
  
  return @file_put_contents(AOSIFY_FILE, $dom->saveXML());
}

register_plugin(
  AOSIFY_ID,
  'AOSify',
  '1.0',
  'multicolor',
  'https://getsimple-ce.ovh/donate',
  'Animations with settings based on aos.js!',
  'settings',
  'aosify_admin_page'
);

add_action('nav-tab', 'createNavTab', array('settings', AOSIFY_ID, 'AOSify'));

add_action('theme-header', 'aosify_front_header');
add_action('theme-footer', 'aosify_front_footer');

function aosify_front_header() {
  $o = aosify_get_opts();
  if($o['enabled'] !== '1') return;

  if($o['load_cdn'] === '1') {
    echo "\n<link rel=\"stylesheet\" href=\"" . htmlspecialchars($o['cdn_css']) . "\">\n";
  }
}

function aosify_front_footer() {
  $o = aosify_get_opts();
  if($o['enabled'] !== '1') return;

  if($o['load_cdn'] === '1') {
    echo "\n<script src=\"" . htmlspecialchars($o['cdn_js']) . "\"></script>\n";
  }

  $config = array(
    'animate_headings' => ($o['animate_headings'] === '1' && $o['aos_headings'] !== 'none'),
    'animate_p'        => ($o['animate_p'] === '1' && $o['aos_p'] !== 'none'),
    'animate_lists'    => ($o['animate_lists'] === '1' && $o['aos_lists'] !== 'none'),
    'animate_images'   => ($o['animate_images'] === '1' && $o['aos_images'] !== 'none'),
    'animate_links'    => ($o['animate_links'] === '1' && $o['aos_links'] !== 'none'),

    'aos_headings'     => $o['aos_headings'],
    'aos_p'            => $o['aos_p'],
    'aos_lists'        => $o['aos_lists'],
    'aos_images'       => $o['aos_images'],
    'aos_links'        => $o['aos_links'],

    'duration'         => (int)$o['duration'],
    'offset'           => (int)$o['offset'],
    'delay'            => (int)$o['delay'],
    'easing'           => $o['easing'],
    'once'             => ($o['once'] === '1'),

    'disable_mobile'   => ($o['disable_mobile'] === '1'),
    'mobile_width'     => (int)$o['mobile_width'],

    'exclude_selector' => $o['exclude_selector']
  );

  echo "\n<script>window.AOSIFY=" . json_encode($config) . ";</script>\n";
  echo "\n<script src=\"" . AOSIFY_URL . "assets/aosify.js\"></script>\n";
}

function aosify_admin_page() {
  $o = aosify_get_opts();
  $choices = aosify_animation_choices();
  $easings = array('linear','ease','ease-in','ease-out','ease-in-out','ease-in-back','ease-out-back','ease-in-out-back','ease-in-sine','ease-out-sine','ease-in-out-sine','ease-in-quad','ease-out-quad','ease-in-out-quad','ease-in-cubic','ease-out-cubic','ease-in-out-cubic','ease-in-quart','ease-out-quart','ease-in-out-quart');

  if(isset($_POST['aosify_save'])) {
    if (!defined('GSNOCSRF') || (GSNOCSRF == FALSE)) {
      $nonce = isset($_POST['nonce']) ? $_POST['nonce'] : '';
      if(!check_nonce($nonce, 'save')) {
        die('CSRF detected!');
      }
    }
    
    $o['enabled']  = isset($_POST['enabled']) ? '1' : '0';
    $o['load_cdn'] = isset($_POST['load_cdn']) ? '1' : '0';
    $o['cdn_css']  = trim($_POST['cdn_css'] ?? $o['cdn_css']);
    $o['cdn_js']   = trim($_POST['cdn_js'] ?? $o['cdn_js']);

    $o['animate_headings'] = isset($_POST['animate_headings']) ? '1' : '0';
    $o['animate_p']        = isset($_POST['animate_p']) ? '1' : '0';
    $o['animate_lists']    = isset($_POST['animate_lists']) ? '1' : '0';
    $o['animate_images']   = isset($_POST['animate_images']) ? '1' : '0';
    $o['animate_links']    = isset($_POST['animate_links']) ? '1' : '0';

    $o['aos_headings'] = $_POST['aos_headings'] ?? $o['aos_headings'];
    $o['aos_p']        = $_POST['aos_p'] ?? $o['aos_p'];
    $o['aos_lists']    = $_POST['aos_lists'] ?? $o['aos_lists'];
    $o['aos_images']   = $_POST['aos_images'] ?? $o['aos_images'];
    $o['aos_links']    = $_POST['aos_links'] ?? $o['aos_links'];

    foreach (array('aos_headings','aos_p','aos_lists','aos_images','aos_links') as $k) {
      if(!isset($choices[$o[$k]])) $o[$k] = 'fade-up';
    }

    $o['duration'] = (string)max(0, (int)($_POST['duration'] ?? 800));
    $o['offset']   = (string)max(0, (int)($_POST['offset'] ?? 120));
    $o['delay']    = (string)max(0, (int)($_POST['delay'] ?? 0));
    $o['easing']   = in_array($_POST['easing'] ?? '', $easings) ? $_POST['easing'] : 'ease';
    $o['once']     = isset($_POST['once']) ? '1' : '0';

    $o['disable_mobile'] = isset($_POST['disable_mobile']) ? '1' : '0';
    $o['mobile_width']   = (string)max(320, (int)($_POST['mobile_width'] ?? 768));

    $o['exclude_selector'] = trim($_POST['exclude_selector'] ?? '');

    if(aosify_save_opts($o)) {
      echo '<div class="updated"><p><strong>Settings saved successfully.</strong></p></div>';
    } else {
      echo '<div class="error"><p><strong>Error saving settings.</strong></p></div>';
    }
  }

  $render_select = function($name, $current, $options) {
    echo '<select name="'.htmlspecialchars($name).'" style="min-width:200px;">';
    foreach($options as $val => $label) {
      $sel = ($val === $current) ? ' selected' : '';
      echo '<option value="'.htmlspecialchars($val).'"'.$sel.'>'.htmlspecialchars($label).'</option>';
    }
    echo '</select>';
  };

  ?>
  <h3 class="floated">AOSify Settings</h3>
  <div class="edit-nav clearfix">
    <a href="https://michalsnik.github.io/aos/" target="_blank">AOS Documentation</a>
  </div>

  <form method="post" class="largeform">
    <input type="hidden" name="nonce" value="<?php echo get_nonce('save'); ?>">
    
    <fieldset style="padding:15px;border:1px solid #ddd;margin-bottom:20px;background:#fafafa;">
      <legend style="padding:0 10px;"><strong>General Settings</strong></legend>
      <p>
        <label><input type="checkbox" name="enabled" <?php echo ($o['enabled']==='1'?'checked':''); ?>> <strong>Enable plugin</strong></label><br>
        <label><input type="checkbox" name="load_cdn" <?php echo ($o['load_cdn']==='1'?'checked':''); ?>> Load AOS from CDN</label>
      </p>

      <p>
        <label>CDN CSS URL:</label><br>
        <input type="text" name="cdn_css" class="text" style="width:100%;max-width:600px;" value="<?php echo htmlspecialchars($o['cdn_css']); ?>">
      </p>

      <p>
        <label>CDN JS URL:</label><br>
        <input type="text" name="cdn_js" class="text" style="width:100%;max-width:600px;" value="<?php echo htmlspecialchars($o['cdn_js']); ?>">
      </p>
    </fieldset>

    <fieldset style="padding:15px;border:1px solid #ddd;margin-bottom:20px;background:#fafafa;">
      <legend style="padding:0 10px;"><strong>Elements & Animation Types</strong></legend>
      <p><em>Tip: Select "none" to disable animation for specific element type.</em></p>

      <table class="highlight" style="width:100%;">
        <thead>
          <tr>
            <th style="width:30px;">Enable</th>
            <th>Element Type</th>
            <th style="width:250px;">Animation</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" name="animate_headings" <?php echo ($o['animate_headings']==='1'?'checked':''); ?>></td>
            <td><strong>Headings</strong> (h1–h6)</td>
            <td><?php $render_select('aos_headings', $o['aos_headings'], $choices); ?></td>
          </tr>
          <tr>
            <td><input type="checkbox" name="animate_p" <?php echo ($o['animate_p']==='1'?'checked':''); ?>></td>
            <td><strong>Paragraphs</strong> (p)</td>
            <td><?php $render_select('aos_p', $o['aos_p'], $choices); ?></td>
          </tr>
          <tr>
            <td><input type="checkbox" name="animate_lists" <?php echo ($o['animate_lists']==='1'?'checked':''); ?>></td>
            <td><strong>Lists</strong> (ul/ol/li)</td>
            <td><?php $render_select('aos_lists', $o['aos_lists'], $choices); ?></td>
          </tr>
          <tr>
            <td><input type="checkbox" name="animate_images" <?php echo ($o['animate_images']==='1'?'checked':''); ?>></td>
            <td><strong>Images</strong> (img)</td>
            <td><?php $render_select('aos_images', $o['aos_images'], $choices); ?></td>
          </tr>
          <tr>
            <td><input type="checkbox" name="animate_links" <?php echo ($o['animate_links']==='1'?'checked':''); ?>></td>
            <td><strong>Links</strong> (a)</td>
            <td><?php $render_select('aos_links', $o['aos_links'], $choices); ?></td>
          </tr>
        </tbody>
      </table>
    </fieldset>

    <fieldset style="padding:15px;border:1px solid #ddd;margin-bottom:20px;background:#fafafa;">
      <legend style="padding:0 10px;"><strong>Global AOS Options</strong></legend>
      
      <p>
        <label>Duration (ms):</label><br>
        <input type="number" name="duration" class="text" style="width:100px;" value="<?php echo (int)$o['duration']; ?>">
        <em>How long animation takes</em>
      </p>

      <p>
        <label>Offset (px):</label><br>
        <input type="number" name="offset" class="text" style="width:100px;" value="<?php echo (int)$o['offset']; ?>">
        <em>Trigger offset from original trigger point</em>
      </p>

      <p>
        <label>Delay (ms):</label><br>
        <input type="number" name="delay" class="text" style="width:100px;" value="<?php echo (int)$o['delay']; ?>">
        <em>Delay before animation starts</em>
      </p>

      <p>
        <label>Easing:</label><br>
        <?php 
        $easing_opts = array();
        foreach($easings as $e) $easing_opts[$e] = $e;
        $render_select('easing', $o['easing'], $easing_opts); 
        ?>
        <em>Animation timing function</em>
      </p>

      <p>
        <label><input type="checkbox" name="once" <?php echo ($o['once']==='1'?'checked':''); ?>> Animate only once</label><br>
        <em>Animation happens only once while scrolling down</em>
      </p>

      <p>
        <label>Exclude selector:</label><br>
        <input type="text" name="exclude_selector" class="text" style="width:100%;max-width:400px;" value="<?php echo htmlspecialchars($o['exclude_selector']); ?>">
        <br><em>CSS selector for elements to skip (e.g., .no-aos,[data-no-aos="1"])</em>
      </p>
    </fieldset>

    <fieldset style="padding:15px;border:1px solid #ddd;margin-bottom:20px;background:#fffaf0;border-color:#f90;">
      <legend style="padding:0 10px;"><strong>Mobile Settings</strong></legend>
      
      <p>
        <label><input type="checkbox" name="disable_mobile" <?php echo ($o['disable_mobile']==='1'?'checked':''); ?>> <strong>Disable animations on mobile devices</strong></label><br>
        <em>Improves performance and user experience on phones/tablets</em>
      </p>

      <p>
        <label>Mobile breakpoint (px):</label><br>
        <input type="number" name="mobile_width" class="text" style="width:100px;" value="<?php echo (int)$o['mobile_width']; ?>">
        <em>Screen width below which animations are disabled (default: 768px)</em>
      </p>
    </fieldset>

    <p>
      <input class="submit" type="submit" name="aosify_save" value="Save Settings">
    </p>
  </form>
  
	<style>
	.donateButton{box-shadow:inset 0px 1px 0px 0px #fce2c1;background:linear-gradient(to bottom, #ffc477 5%, #fb9e25 100%);background-color:#ffc477;border-radius:15px;border:1px solid #eeb44f;display:inline-block; cursor:pointer;color:#ffffff!important;font-family:Arial;font-size:15px;font-weight:bold;padding:5px 10px;text-decoration:none!important;text-shadow:0px 1px 0px #cc9f52}.donateButton:hover{background:linear-gradient(to bottom, #fb9e25 5%, #ffc477 100%);background-color:#fb9e25}.donateButton:active{position:relative;top:1px} hr{border:0;height:0;border-top:1px solid rgba(0, 0, 0, 0.1);border-bottom:1px solid rgba(255, 255, 255, 0.3)}
	</style>
	<footer style="margin-top:50px">
		<hr>
		<p style="margin-top:20px">Made with <span class="credit-icon">❤️</span> especially for "<b><?php global $USR; echo $USR; ?></b>". Is this plugin useful to you?
		<a href="https://getsimple-ce.ovh/donate" target="_blank" class="donateButton"><b>Buy Us A Coffee </b><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-opacity="0" d="M17 14v4c0 1.66 -1.34 3 -3 3h-6c-1.66 0 -3 -1.34 -3 -3v-4Z"><animate fill="freeze" attributeName="fill-opacity" begin="0.8s" dur="0.5s" values="0;1"/></path><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="48" stroke-dashoffset="48" d="M17 9v9c0 1.66 -1.34 3 -3 3h-6c-1.66 0 -3 -1.34 -3 -3v-9Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="48;0"/></path><path stroke-dasharray="14" stroke-dashoffset="14" d="M17 9h3c0.55 0 1 0.45 1 1v3c0 0.55 -0.45 1 -1 1h-3"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="14;0"/></path><mask id="lineMdCoffeeHalfEmptyFilledLoop0"><path stroke="#fff" d="M8 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4M12 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4M16 0c0 2-2 2-2 4s2 2 2 4-2 2-2 4 2 2 2 4"><animateMotion calcMode="linear" dur="3s" path="M0 0v-8" repeatCount="indefinite"/></path></mask><rect width="24" height="0" y="7" fill="currentColor" mask="url(#lineMdCoffeeHalfEmptyFilledLoop0)"><animate fill="freeze" attributeName="y" begin="0.8s" dur="0.6s" values="7;2"/><animate fill="freeze" attributeName="height" begin="0.8s" dur="0.6s" values="0;5"/></rect></g></svg></a></p>
	</footer>
	
  <?php
}
