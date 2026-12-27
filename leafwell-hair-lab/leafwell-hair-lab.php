<?php
/**
 * Plugin Name: Leafwell Hair Lab
 * Description: Hair & scalp quiz that recommends the right Leafwell line and size, product-line showcase, and one-click add to cart.
 * Version: 1.0.0
 * Author: Taje Thomas
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Leafwell_Hair_Lab {

	// Product lines: tagline, who it is for, key ingredients, accent colour.
	const LINES = array(
		'soothe'     => array( 'Soothe', 'Calms itchy, tight or sensitive scalps.', 'Sensitive or flaky scalp', 'Aloe, chamomile, oat extract', '#8C7AB8' ),
		'balance'    => array( 'Balance', 'Rebalances scalps that swing oily or dry.', 'Oily roots with dry ends', 'Tea tree, rosemary, jojoba', '#5B84A3' ),
		'detox'      => array( 'Detox', 'Lifts product build-up and pollution residue.', 'Build-up and dull hair', 'Charcoal, apple cider vinegar, mint', '#3E5A57' ),
		'invigorate' => array( 'Invigorate', 'Wakes up the scalp for fuller-looking growth.', 'Thinning or slow growth', 'Peppermint, caffeine, biotin', '#C9842F' ),
		'complete'   => array( 'Complete', 'An everyday all-rounder for strong, shiny hair.', 'Healthy hair, daily care', 'Argan, castor, vitamin E', '#187F3F' ),
	);
	const SIZES = array(
		'1oz' => 'Trial · 1 oz',
		'4oz' => 'Monthly · 4 oz',
		'8oz' => 'Best value · 8 oz',
	);

	public static function init() {
		add_shortcode( 'lw_hair_quiz', array( __CLASS__, 'quiz' ) );
		add_shortcode( 'lw_lines', array( __CLASS__, 'lines' ) );
		add_shortcode( 'lw_feedback', array( __CLASS__, 'feedback_form' ) );
		add_action(
			'init',
			function () {
				register_post_type(
					'lw_feedback',
					array(
						'labels'       => array(
							'name'          => 'Customer feedback',
							'singular_name' => 'Feedback',
							'edit_item'     => 'Feedback',
							'not_found'     => 'No feedback yet',
						),
						'public'       => false,
						'show_ui'      => true,
						'supports'     => array( 'title', 'editor' ),
						'menu_icon'    => 'dashicons-format-chat',
						'map_meta_cap' => true,
						'capabilities' => array( 'create_posts' => 'do_not_allow' ),
					)
				);
			}
		);
		add_action( 'admin_post_nopriv_lw_feedback', array( __CLASS__, 'handle_feedback' ) );
		add_action( 'admin_post_lw_feedback', array( __CLASS__, 'handle_feedback' ) );
		add_filter(
			'manage_lw_feedback_posts_columns',
			function ( $c ) {
				return array(
					'cb'         => $c['cb'],
					'title'      => 'From',
					'lw_product' => 'Product',
					'lw_rating'  => 'Rating',
					'date'       => 'Received',
				);
			}
		);
		add_action(
			'manage_lw_feedback_posts_custom_column',
			function ( $col, $id ) {
				// Feedback holds customers' details: show it only to people who may edit it.
				if ( ! current_user_can( 'edit_post', $id ) ) {
					return;
				}
				if ( $col === 'lw_product' ) {
					echo esc_html( get_post_meta( $id, 'product', true ) );
				}
				if ( $col === 'lw_rating' ) {
					echo esc_html( str_repeat( '★', (int) get_post_meta( $id, 'rating', true ) ) );
				}
			},
			10,
			2
		);
		add_action(
			'wp_enqueue_scripts',
			function () {
				wp_register_style( 'lw-lab', false, array(), '1.0' );
				wp_register_script( 'lw-lab', false, array(), '1.0', true );
			}
		);
	}

	/** Map line => size => [id, price, url, image] from the WooCommerce catalogue (matched by product name). */
	private static function catalogue() {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}
		$map = array();
		foreach ( wc_get_products(
			array(
				'limit'  => 100,
				'status' => 'publish',
			)
		) as $p ) {
			$name = strtolower( $p->get_name() );
			foreach ( self::LINES as $k => $l ) {
				if ( strpos( $name, strtolower( $l[0] ) ) === false ) {
					continue;
				}
				foreach ( array_keys( self::SIZES ) as $sz ) {
					if ( strpos( str_replace( ' ', '', $name ), $sz ) !== false ) {
						$img              = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
						$map[ $k ][ $sz ] = array(
							'id'    => $p->get_id(),
							'price' => html_entity_decode( wp_strip_all_tags( wc_price( $p->get_price() ) ) ),
							'url'   => get_permalink( $p->get_id() ),
							'img'   => $img ? $img : '',
							'cart'  => esc_url_raw( add_query_arg( 'add-to-cart', $p->get_id(), wc_get_cart_url() ) ),
						);
					}
				}
			}
		}
		return $map;
	}

	private static function assets( $js = '' ) {
		wp_enqueue_style( 'lw-lab' );
		wp_add_inline_style( 'lw-lab', self::css() );
		if ( $js ) {
			wp_enqueue_script( 'lw-lab' );
			wp_add_inline_script( 'lw-lab', $js );
		}
	}

	public static function lines() {
		$cat = self::catalogue();
		self::assets();
		$out = '<div class="lw-lines">';
		foreach ( self::LINES as $k => $l ) {
			$sizes = $cat[ $k ] ?? array();
			$first = $sizes['1oz'] ?? reset( $sizes );
			$img   = $sizes['8oz']['img'] ?? ( $first['img'] ?? '' );
			$out  .= '<article class="lw-line" style="--lc:' . esc_attr( $l[4] ) . '">'
			. ( $img ? '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( 'Leafwell ' . $l[0] ) . '" loading="lazy">' : '' )
			. '<span class="lw-tag">' . esc_html( $l[2] ) . '</span><h3>' . esc_html( $l[0] ) . '</h3><p>' . esc_html( $l[1] ) . '</p>'
			. '<p class="lw-ing"><strong>Key ingredients:</strong> ' . esc_html( $l[3] ) . '</p>'
			. '<div class="lw-sizes">';
			foreach ( self::SIZES as $sz => $label ) {
				if ( ! empty( $sizes[ $sz ] ) ) {
					$out .= '<a href="' . esc_url( $sizes[ $sz ]['url'] ) . '"><b>' . esc_html( strtoupper( $sz ) ) . '</b><span>' . esc_html( $sizes[ $sz ]['price'] ) . '</span></a>';
				}
			}
			$out .= '</div></article>';
		}
		return $out . '</div>';
	}

	public static function quiz() {
		$data = array(
			'lines' => self::LINES,
			'sizes' => self::SIZES,
			'cat'   => self::catalogue(),
		);
		self::assets( 'window.LW_LAB=' . wp_json_encode( $data ) . ';' . self::quiz_js() );
		$q = array(
			array(
				'concern',
				'What bothers you most about your hair or scalp?',
				array(
					array( 'soothe', 'Itchy, tight or flaky scalp' ),
					array( 'balance', 'Oily roots, dry ends' ),
					array( 'detox', 'Build-up, dull or heavy hair' ),
					array( 'invigorate', 'Thinning or slow growth' ),
					array( 'complete', 'Nothing major, I want healthy hair' ),
				),
			),
			array(
				'scalp',
				'How does your scalp feel by day two after washing?',
				array(
					array( 'balance', 'Greasy already' ),
					array( 'soothe', 'Tight, dry or itchy' ),
					array( 'complete', 'Comfortable' ),
					array( 'detox', 'Coated, especially after styling products' ),
				),
			),
			array(
				'style',
				'Which best describes your routine?',
				array(
					array( 'detox', 'Lots of gels, edge control or protective styles' ),
					array( 'invigorate', 'Braids or tight styles that pull on edges' ),
					array( 'soothe', 'Frequent colour, relaxers or heat' ),
					array( 'complete', 'Low-maintenance, mostly natural' ),
				),
			),
			array(
				'size',
				'How would you like to start?',
				array(
					array( '1oz', 'Try it first (1 oz)' ),
					array( '4oz', 'A month’s supply (4 oz)' ),
					array( '8oz', 'Best value (8 oz)' ),
				),
			),
		);
		ob_start(); ?>
	<div class="lw-quiz" id="hair-quiz">
		<div class="lw-progress" aria-hidden="true"><i></i></div>
		<p class="lw-step-count">Question <span>1</span> of <?php echo count( $q ); ?></p>
		<?php foreach ( $q as $i => $qq ) : ?>
		<fieldset class="lw-q<?php echo $i ? '' : ' is-on'; ?>" data-key="<?php echo esc_attr( $qq[0] ); ?>">
			<legend><?php echo esc_html( $qq[1] ); ?></legend>
			<div class="lw-opts">
			<?php foreach ( $qq[2] as $o ) : ?>
				<button type="button" class="lw-opt" data-v="<?php echo esc_attr( $o[0] ); ?>"><?php echo esc_html( $o[1] ); ?></button>
			<?php endforeach; ?>
			</div>
			<?php
			if ( $i ) :
				?>
				<button type="button" class="lw-back">&larr; Back</button>
				<?php
			endif;
			?>
		</fieldset>
		<?php endforeach; ?>
		<div class="lw-result" aria-live="polite" hidden></div>
	</div>
		<?php
		return ob_get_clean();
	}

	public static function feedback_form() {
		self::assets(
			<<<'JS'
(function(){var f=document.querySelector('.lw-fb');if(!f)return;var stars=f.querySelectorAll('.lw-stars input');f.addEventListener('submit',function(e){var ok=true;[].forEach.call(f.querySelectorAll('[required]'),function(el){var bad=el.type==='radio'?!f.querySelector('[name='+el.name+']:checked'):(!el.value.trim()||!el.checkValidity());(el.type==='radio'?el.closest('.lw-stars'):el).classList.toggle('lw-bad',bad);if(bad)ok=false});if(!ok)e.preventDefault()})})();
JS
		);
		if ( isset( $_GET['lw_thanks'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
			return '<div class="lw-quiz lw-thanks"><h3>Thank you!</h3><p>Your feedback has been sent to the Leafwell team. We read every message.</p></div>';
		}
		$err  = isset( $_GET['lw_err'] ) ? '<p class="lw-err">Please add your name, a valid email, a rating and a message.</p>' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$opts = '<option>Not sure / general</option>';
		foreach ( self::LINES as $l ) {
			$opts .= '<option>' . esc_html( $l[0] ) . '</option>';
		}
		$stars = '';
		for ( $i = 5; $i >= 1; $i-- ) {
			$stars .= '<input type="radio" id="lw-r' . $i . '" name="rating" value="' . $i . '" required><label for="lw-r' . $i . '" title="' . $i . ' stars">★</label>';
		}
		return '<form class="lw-quiz lw-fb" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate>' . $err
		. '<input type="hidden" name="action" value="lw_feedback">' . wp_nonce_field( 'lw_feedback', 'lw_nonce', true, false )
		. '<p style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="lw_web" tabindex="-1" autocomplete="off"></p>'
		. '<div class="lw-grid"><label>Your name<input type="text" name="name" required autocomplete="name"></label><label>Email<input type="email" name="email" required autocomplete="email"></label></div>'
		. '<label>Which product did you use?<select name="product">' . $opts . '</select></label>'
		. '<fieldset class="lw-rate"><legend>Your rating</legend><div class="lw-stars">' . $stars . '</div></fieldset>'
		. '<label>Tell us more<textarea name="message" rows="5" required></textarea></label>'
		. '<button type="submit" class="lw-btn" style="border:0">Send feedback</button></form>';
	}

	public static function handle_feedback() {
		$back = remove_query_arg( array( 'lw_err', 'lw_thanks' ), ( wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		if ( ! isset( $_POST['lw_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lw_nonce'] ) ), 'lw_feedback' ) || ! empty( $_POST['lw_web'] ) ) {
			wp_safe_redirect( $back );
			exit;
		}
		$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$rating  = max( 0, min( 5, (int) ( $_POST['rating'] ?? 0 ) ) );
		$product = sanitize_text_field( wp_unslash( $_POST['product'] ?? '' ) );
		$msg     = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
		if ( ! $name || ! is_email( $email ) || ! $rating || ! $msg ) {
			wp_safe_redirect( add_query_arg( 'lw_err', 1, $back ) . '#content' );
			exit;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'lw_feedback',
				'post_status'  => 'publish',
				'post_title'   => $name . ' (' . $email . ')',
				'post_content' => $msg,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'product', $product );
			update_post_meta( $id, 'rating', $rating );
			update_post_meta( $id, 'email', $email );
			wp_mail( get_option( 'admin_email' ), 'New Leafwell feedback (' . $rating . '★)', "From: $name <$email>\nProduct: $product\nRating: $rating/5\n\n$msg", array( 'Reply-To: ' . $email ) );
		}
		wp_safe_redirect( add_query_arg( 'lw_thanks', 1, $back ) . '#content' );
		exit;
	}

	private static function quiz_js() {
		return <<<'JS'
(function(){var q=document.getElementById('hair-quiz');if(!q)return;var D=window.LW_LAB,steps=q.querySelectorAll('.lw-q'),res=q.querySelector('.lw-result'),bar=q.querySelector('.lw-progress i'),cnt=q.querySelector('.lw-step-count span'),ans={},at=0;
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function go(i){at=i;[].forEach.call(steps,function(s,k){s.classList.toggle('is-on',k===i)});bar.style.width=(i/steps.length*100)+'%';cnt.textContent=Math.min(i+1,steps.length);q.querySelector('.lw-step-count').hidden=i>=steps.length}
function result(){var score={};['concern','scalp','style'].forEach(function(k,w){var v=ans[k];score[v]=(score[v]||0)+[3,2,1][w]});var order=Object.keys(score).sort(function(a,b){return score[b]-score[a]}),best=order[0],pair=order[1]&&order[1]!==best?order[1]:(best==='complete'?'detox':'complete'),L=D.lines[best],sz=ans.size,p=(D.cat[best]||{})[sz],P2=D.lines[pair],p2=(D.cat[pair]||{})['1oz'];
var h='<div class="lw-res-card" style="--lc:'+L[4]+'">'+(p&&p.img?'<img src="'+esc(p.img)+'" alt="">':'')+'<div><p class="lw-eyebrow">Your match</p><h3>Leafwell '+esc(L[0])+'</h3><p>'+esc(L[1])+'</p><p class="lw-ing"><strong>Why:</strong> best for '+esc(L[2].toLowerCase())+'. Key ingredients: '+esc(L[3])+'.</p>';
if(p){h+='<div class="lw-buy"><strong>'+esc(D.sizes[sz])+' &middot; '+esc(p.price)+'</strong><a class="lw-btn" href="'+esc(p.cart)+'">Add to cart</a><a class="lw-link" href="'+esc(p.url)+'">View product</a></div>'}
h+='</div></div>';if(p2){h+='<div class="lw-pair">Pairs well with <strong>Leafwell '+esc(P2[0])+'</strong> once a week. <a href="'+esc(p2.cart)+'">Add the 1 oz trial ('+esc(p2.price)+')</a></div>'}
h+='<button type="button" class="lw-restart">Retake the quiz</button>';res.innerHTML=h;res.hidden=false;go(steps.length);bar.style.width='100%'}
q.addEventListener('click',function(e){var o=e.target.closest('.lw-opt');if(o){var s=o.closest('.lw-q');ans[s.getAttribute('data-key')]=o.getAttribute('data-v');[].forEach.call(s.querySelectorAll('.lw-opt'),function(b){b.classList.toggle('is-picked',b===o)});setTimeout(function(){at+1<steps.length?go(at+1):result()},220);return}
if(e.target.closest('.lw-back')){go(Math.max(0,at-1));return}if(e.target.closest('.lw-restart')){ans={};res.hidden=true;[].forEach.call(q.querySelectorAll('.is-picked'),function(b){b.classList.remove('is-picked')});go(0)}});go(0)})();
JS;
	}

	private static function css() {
		return <<<'CSS'
.lw-lines{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px}
.lw-line{background:#fff;border-radius:22px;padding:18px;border:1px solid rgba(18,53,36,.07);box-shadow:0 12px 30px rgba(18,53,36,.08);border-top:5px solid var(--lc);display:flex;flex-direction:column;transition:transform .2s}
.lw-line:hover{transform:translateY(-4px)}
.lw-line img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:16px;margin-bottom:12px;background:#F4F8F5}
.lw-line h3{margin:.3em 0 .2em;font-size:1.5rem!important}.lw-line p{margin:.2em 0 .6em;color:#4B5B52;font-size:.95rem}
.lw-tag{align-self:flex-start;font-size:.72rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;color:var(--lc);background:color-mix(in srgb,var(--lc) 12%,#fff);padding:4px 10px;border-radius:999px}
.lw-ing{font-size:.85rem!important}
.lw-sizes{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-top:auto}
.lw-sizes a{display:flex;flex-direction:column;align-items:center;padding:8px 4px;border:1px solid rgba(18,53,36,.15);border-radius:12px;text-decoration:none;color:#123524;font-size:.8rem;transition:all .15s}
.lw-sizes a:hover{border-color:var(--lc);background:color-mix(in srgb,var(--lc) 8%,#fff)}.lw-sizes b{font-size:.85rem}
.lw-quiz{background:#fff;border-radius:26px;padding:clamp(20px,4vw,40px);box-shadow:0 20px 50px rgba(18,53,36,.12);border:1px solid rgba(18,53,36,.06);max-width:820px;margin:0 auto}
.lw-progress{height:6px;background:#E3EFE7;border-radius:6px;overflow:hidden;margin-bottom:14px}.lw-progress i{display:block;height:100%;width:0;background:#187F3F;transition:width .35s}
.lw-step-count{font-size:.85rem;color:#5C6E64;margin:0 0 6px}
.lw-q{display:none;border:0;margin:0;padding:0}.lw-q.is-on{display:block;animation:lwIn .35s ease}@keyframes lwIn{from{opacity:0;transform:translateX(12px)}}
.lw-q legend{font-family:"DM Serif Display",Georgia,serif;font-size:clamp(1.4rem,3vw,1.9rem);color:#123524;margin-bottom:18px;line-height:1.2}
.lw-opts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.lw-opt{background:#F4F8F5!important;color:#123524!important;border:1.5px solid transparent!important;border-radius:16px!important;padding:16px 18px!important;text-align:left!important;font-weight:500!important;font-size:1rem!important;box-shadow:none!important;transition:all .15s!important;line-height:1.35!important}
.lw-opt:hover{border-color:#187F3F!important;background:#EAF5EE!important;transform:none!important}.lw-opt.is-picked{background:#187F3F!important;color:#fff!important}
.lw-back,.lw-restart{background:none!important;color:#187F3F!important;box-shadow:none!important;padding:10px 0!important;margin-top:10px;font-weight:600!important}
.lw-res-card{display:grid;grid-template-columns:200px 1fr;gap:24px;align-items:center;border-left:5px solid var(--lc);padding-left:20px}
.lw-res-card img{width:100%;border-radius:18px;background:#F4F8F5}
.lw-res-card h3{font-family:"DM Serif Display",Georgia,serif;font-weight:400;font-size:2rem;margin:.1em 0 .3em;color:var(--lc)}
.lw-eyebrow{text-transform:uppercase;letter-spacing:.08em;font-size:.75rem;font-weight:700;color:#187F3F;margin:0}
.lw-buy{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:12px}
.lw-btn{background:#187F3F;color:#fff!important;padding:.75em 1.5em;border-radius:999px;text-decoration:none;font-weight:600;box-shadow:0 10px 22px rgba(24,127,63,.3)}.lw-btn:hover{background:#11632F}
.lw-link{color:#187F3F;font-weight:600}
.lw-pair{margin-top:18px;background:#F4F8F5;border-radius:14px;padding:14px 18px;font-size:.95rem}
.lw-fb label{display:block;font-weight:600;font-size:.92rem;margin-bottom:14px;color:#123524}.lw-fb input:not([type=radio]),.lw-fb select,.lw-fb textarea{width:100%;margin-top:6px}
.lw-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.lw-rate{border:0;padding:0;margin:0 0 14px}.lw-rate legend{font-weight:600;font-size:.92rem;color:#123524;margin-bottom:4px}
.lw-stars{display:inline-flex;flex-direction:row-reverse;gap:4px}.lw-stars input{position:absolute;opacity:0}.lw-stars label{font-size:2rem;color:#CBD8CF;cursor:pointer;margin:0;transition:color .15s}
.lw-stars input:checked~label,.lw-stars label:hover,.lw-stars label:hover~label{color:#E3A008}.lw-stars input:focus-visible+label{outline:2px solid #187F3F;border-radius:4px}
.lw-bad{border-color:#D93025!important;box-shadow:0 0 0 3px rgba(217,48,37,.15)!important;border-radius:8px}.lw-err{background:#FDECEA;color:#B3261E;border-radius:12px;padding:12px 16px}.lw-thanks{text-align:center}
@media(max-width:700px){.lw-grid{grid-template-columns:1fr}.lw-opts{grid-template-columns:1fr}.lw-res-card{grid-template-columns:1fr;border-left:0;padding-left:0;border-top:5px solid var(--lc);padding-top:14px}.lw-res-card img{max-width:220px}}
CSS;
	}
}
Leafwell_Hair_Lab::init();
