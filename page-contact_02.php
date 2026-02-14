<?php
/*
 Template Name:お見積り
 */
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>

function add_ikisaki(days){
	mokuteki_num = 0;
	ikisaki_id = "ikisaki"+ String(days);
	mokuteki_num = $("#" + ikisaki_id).children().length+2;
	if(mokuteki_num > 10){
		alert("行先は10か所まで登録可能です。");
	} else {
			$("#" + ikisaki_id).append("<div class=" + ikisaki_id + ">" + $("#" + ikisaki_id + "_html")[0].innerHTML.replace(/_num_/g,mokuteki_num) + "</div>").show();
	}
}

function remove_ikisaki(that, days){
	ikisaki_class = ".ikisaki"+ String(days);
	$(that).parents(ikisaki_class).remove();

	$(ikisaki_class).each(function(index,element){
		let elments = $("*[name^='ikisakinum']",element);
		e = $(elments)
		if(e.text().match(/\[\d+\]/)){
			e.text(e.text().replace(/\[\d+\]/,'[' +(index+2) + ']'));
		}

		let elments2 = $("*[name^='mokuteki-']",element);
		elments2.each(function(i,e){
			e = $(e);
			e.attr("name",e.attr('name').replace(/\d{2,}/, (days*10)+index+2));
	});
	});

}
</script>

<?php get_header(); ?>

			<div id="content">
				<div id="head-image">
					<h1><img src="./images/08_02_contact_top.jpg" alt="お見積り" /></h1>
				</div>
				<div id="inner-content" class="wrap cf">
					<main id="main" class="m-all t-2of3 d-2col cf" role="main">
						<section id="section01" class="entry-content cf">
							<img src="./images/08_banner.png" alt="初めての方でもお気軽にご相談ください" />
						</section>
							<section id="section03" class="entry-content cf">
							<h2>お見積りのご依頼はこちらから</h2>
							<?php echo do_shortcode( '[contact-form-7 id="56" title="mitsumori"]' ); ?>
						</section>
						<hr>
						<div id="contact-banner">
							<a href="<?php echo esc_url( home_url('/contact/') ); ?>"><img src="<?php echo get_template_directory_uri().'/'; ?>library/images/banner.png" alt="お気軽にお問い合わせください" /></a>
						</div>
					</main>

					<?php get_sidebar(); ?>
				</div>

			</div>

<?php get_footer(); ?>
