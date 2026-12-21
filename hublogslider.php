<?php
/**
 * hublogslider.php
 *
 * @テーマ名 hublog
 * トップページ用スライドショーパーツ
 */
global $post;

$my_posts = get_posts( array(
    'post_type' => 'slideimage',
    'posts_per_page' => 5,
    'orderby' => 'date',
    'order' => 'ASC'
) );

if ( empty( $my_posts ) ) {
    return;
}
?>

<?php // 他のテンプレートでこのパーツを単独利用する場合の読み込み。 ?>
<?php if ( ! wp_style_is( 'hublog-child-slick-theme', 'done' ) ) : ?>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('stylesheet_directory'); ?>/js/slick/slick.css" media="screen" />
<link rel="stylesheet" type="text/css" href="<?php bloginfo('stylesheet_directory'); ?>/js/slick/slick-theme.css" media="screen" />
<?php endif; ?>
<?php if ( ! wp_script_is( 'hublog-child-slick', 'enqueued' ) && ! wp_script_is( 'hublog-child-slick', 'done' ) ) : ?>
<script defer src="<?php bloginfo('stylesheet_directory'); ?>/js/slick/slick.min.js"></script>
<?php endif; ?>

<style>
/* 初期化前や JavaScript が使えない場合も先頭の写真とリンクを表示。 */
#slideshow > .slider-wrap:not(.slick-initialized) > .slide-attachment:first-child {
  display: block;
}
#slideshow > .slider-wrap:not(.slick-initialized) > .slide-attachment ~ .slide-attachment {
  display: none;
}

/* Slick標準のローディング表示を無効化 */
#slideshow .slick-loading .slick-list {
  background: none !important;
}

#slideshow .slick-loading .slick-track {
  visibility: visible !important;
}

#home-slider {
  position: relative;
  background: #f7f5f2;
  overflow: hidden;
  height: 70vh;
}

#home-slider .edit_slider.billboard {
  position: absolute;
  right: 0;
  top: 0;
  display: inline-block;
  padding: 0.5em;
  background: #fff;
  border: 1px solid #ccc;
  z-index: 999;
}

#slideshow {
  position: relative;
  background: #f7f5f2;
  opacity: 1;
}

.slider-wrap {
  margin: 0 auto;
  overflow: hidden;
}

.slider-wrap,
.post.slide-attachment {
  height: 80vh;
  min-height: 560px;
}

.post.slide-attachment {
  position: relative;
  display: block;
  background: #f7f5f2;
  overflow: hidden;
}

/* 写真自体は隠さず、切り替え時のフェードは Slick に任せる。 */
.post.slide-attachment img.wp-post-image {
  display: block;
  width: 100%;
  height: inherit !important;
  object-fit: cover;
  opacity: 1;
}

.color_filter {
  position: absolute;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  display: block;
  pointer-events: none;
  z-index: 1;
}



/* 表示中スライドのテキストをフェードイン */
#slideshow.is-image-fadein .slick-current .slide-text,
#slideshow.is-image-fadein .slick-current.post.slide-attachment .slide-text {
  opacity: 1;
}


/* ズームアニメーション */
@keyframes fadezoom {
  0% {
    transform: scale(1.08);
  }
  100% {
    transform: scale(1.0);
  }
}

.slick-animation {
  animation: fadezoom 5s 0s forwards;
}

/* Slick dots */
#slideshow .slick-dots {
  z-index: 5;
}


@media screen and (max-width: 575.98px) {
  .slider-wrap,
  .post.slide-attachment {
    height: 70vh;
    min-height: 420px;
  }

  .post.slide-attachment img.wp-post-image {
    width: auto;
    max-width: none !important;
    position: absolute;
    left: 50%;
    top: 0;
    transform: translateX(-50%);
  }

  @keyframes fadezoom2 {
    0% {
      transform: translateX(-50%) scale(1);
    }
    100% {
      transform: translateX(-50%) scale(1.1);
    }
  }

  .slick-animation {
    animation: fadezoom2 5s 0s forwards;
  }
}

#home-slider.hublogslider{}
.post.slide-attachment{
position: relative;
}
.post.slide-attachment .slide-text{
position: absolute;
max-width: 1280px !important;
left:calc(50vw - 50% );
top: 50%;
right:0;
color: #fff;
text-shadow: 0 0 0.3em rgba(0,0,0,0.90);
width: 100vw;
transform: translateY( calc(-50% - 1em));
}
.post.slide-attachment .slide-text{
padding: 1em 2em;
font-size: clamp(1.063rem, 0.583rem + 2.4vw, 2.5rem);

}

@media screen and (min-width: 1279.98px) {
.post.slide-attachment .slide-text{
padding: 1em 0;
left:calc(50vw - 620px );
}
}
	
@media screen and (max-width: 991.98px) {
.slider-wrap,
.post.slide-attachment {
height: 70vh;
	overflow: hidden;
}
}
	
	
@media screen and (max-width: 767.98px) {
	
.post.slide-attachment .slide-text{
top: 0;
transform: translateY(0);
right:0;
  -ms-writing-mode: tb-rl;
  writing-mode: vertical-rl;
	padding: 2em 1em;
	display: inline-block;
	height:100%;
	font-size: 3vh;
/*	text-align: center;*/
}
	
}
</style>

<div class="slick-slider hublogslider" id="slideshow">
    <div class="center-item slider-wrap posts">
        <?php
        $slide_count = 0;

        foreach ( $my_posts as $post ):
            setup_postdata( $post );
        $slide_count++;

        $post_title = get_the_title();
        $slide_url = post_custom( 'slide_url' );
        $slide_target = get_post_meta( get_the_ID(), 'slide_target', true );

        $img_attr = array(
            'alt' => $post_title,
            'title' => $post_title,
            /*
             * スマホ縦画面では object-fit: cover により画像が高さ基準で拡大されます。
             * sizes="100vw" のままだとブラウザが小さめの srcset 画像を選びやすく、
             * ヒーロー表示時に引き伸ばされてぼやけるため、スマホ時は実描画幅に近い値を指定します。
             */
            'sizes' => '(max-width: 767px) 150vh, 100vw'
        );

        // 1枚目は優先読み込み、2枚目以降は遅延読み込み
        if ( $slide_count === 1 ) {
            $img_attr[ 'loading' ] = 'eager';
            $img_attr[ 'fetchpriority' ] = 'high';
            // EWWW の遅延処理から先頭だけを外し、HTML の srcset をそのまま使う。
            $img_attr[ 'data-skip-lazy' ] = '1';
        } else {
            $img_attr[ 'loading' ] = 'lazy';
            $img_attr[ 'fetchpriority' ] = 'low';
        }
        ?>
        <?php if ( $slide_url ) : ?>
        <a class="post slide-attachment" href="<?php echo esc_url( $slide_url ); ?>" title="<?php echo esc_attr( $post_title ); ?>"<?php if ( $slide_target == 1 ) : ?> target="_blank" rel="noopener"<?php endif; ?>>
        <?php else : ?>
        <span class="post slide-attachment" title="<?php echo esc_attr( $post_title ); ?>">
        <?php endif; ?>
        <?php
        /*
         * スライダー専用サイズを使いつつ、sizes属性でブラウザのsrcset選択を調整します。
         * さらに荒さが残る場合は、functions.php側でスマホ専用/高解像度の画像サイズ追加を検討します。
         */
        if ( has_post_thumbnail() ) {
            the_post_thumbnail( 'larhublog_slider_pcge', $img_attr );
        }
        ?>
        <?php if ( post_custom( 'slideimage_filter_css' ) ) : ?>
        <span class="color_filter" style="<?php echo esc_attr( SCF::get( 'slideimage_filter_css' ) ); ?>"></span>
        <?php endif; ?>
        <div class="slide-text">
            <div class="slide-text_title mincho">
                <?php the_title(); ?>
            </div>
            <?php the_content(); ?>
        </div>
        <?php if ( $slide_url ) : ?>
        </a>
        <?php else : ?>
        </span>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php wp_reset_postdata(); ?>
    </div></div>

<?php if ( is_user_logged_in() ) : ?>
  <div class="edit_slider billboard">
    <a target="_blank" href="/wp-admin/edit.php?post_type=slideimage">スライドショーを編集</a>
  </div>
<?php endif; ?>

<script>
jQuery(function($) {
  const $slideshow = $('#slideshow.hublogslider');
  const $slider = $slideshow.children('.slider-wrap');
  if (!$slider.length || typeof $.fn.slick !== 'function') return;

  function start() {
    if ($slider.hasClass('slick-initialized')) return;
    $slider
      .on('init', function () {
        $slideshow.addClass('is-image-ready is-image-fadein');
        $(this).find('.slick-current img.wp-post-image').addClass('slick-animation');
      })
      .on('beforeChange', function (event, slick, current, next) {
        slick.$slides.eq(next).find('img.wp-post-image').addClass('slick-animation');
        slick.$slides.eq(current).find('img.wp-post-image').addClass('stop-animation');
      })
      .on('afterChange', function () {
        $(this).find('.stop-animation').removeClass('stop-animation slick-animation');
      })
      .slick({
        autoplay: true,
        infinite: true,
        fade: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        speed: 1000,
        autoplaySpeed: 4000,
        pauseOnFocus: false,
        pauseOnHover: false
      });
  }

  // 1枚目はそのまま描画し、読み込み後に自動再生を始める。画像エラー時も後続を表示。
  const first = $slider.children('.slide-attachment').first().find('img.wp-post-image').get(0);
  if (first && !first.complete) {
    $(first).one('load error', start);
  } else {
    start();
  }
});
</script>
