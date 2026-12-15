<?php
/**
 * Template Name: TOP（旧デザイン・2025年4月版）
 *
 * 2025年4月時点のTOPを復元したテンプレート。
 * 本文は当時のTOP（固定ページ「ホーム」ID:72）の中身そのまま。
 *
 * ヘッダー（ロゴ・グローバルメニュー・FVスライダー）と
 * フッター（診療カレンダー・新着情報・医院情報）は header.php / footer.php が出すので、
 * ここには書かない。2025年4月当時と同じ構成。
 *
 * ・FVスライダーは header.php の is_front_page() 分岐で出る
 * ・footer.php の「診療案内」一覧は !is_front_page() で抑止されるため、
 *   TOPでは下の本文側の診療案内だけが出る（当時と同じ）
 *
 * @package kobe-asteo
 */
get_header();
?>

<div class="inner" id="point2">
	<div class="contents2">
		<section>
			<h2>三宮で歯科治療は当院へ</h2>
			<p>神戸三宮アステオ歯科では、MTAセメントやドックスベストといった薬で虫歯治療する歯科治療からマイクロスコープを用いた根管治療（歯根治療）、そして審美的なセラミック治療まで様々な治療を提供している歯科医院です。一般的な保険診療にも対応しておりますので、歯科治療を必要とされている方は、是非、神戸三ノ宮駅からすぐの歯科（歯医者）神戸三宮アステオ歯科へご来院下さい。</p>
			<div id="po0">
				<div class="poin">
					<h3>再発させない精密根管治療</h3>
					<p>ひどい虫歯で既に他院にて「抜歯しなければならない」と宣告された方も、根管治療（歯根治療）によって抜歯を免れることができるかもしれません。「昔治療した歯が痛む」「虫歯を放置している」「放置し過ぎて痛みすら感じない」ような方は、抜歯になる前に神戸市中央区の歯科（歯医者）神戸三宮アステオ歯科にご相談ください。</p>
					<a href="end/">Read more →</a>
				</div>
				<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/po0.jpg" alt="根管治療" class="sp"/>
			</div>
			<div class="oh">
				<div id="po1">
					<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/po1-2.jpg" alt="極力削らない虫歯治療"/>
					<div class="poin">
						<h3>極力削らない虫歯治療</h3>
						<p>神戸市中央区の歯科（歯医者）神戸三宮アステオ歯科では、必要最小限だけ歯を削り、ドックスベストと呼ばれる薬を詰めることで虫歯を殺菌する治療法を導入しております。半永久的に殺菌し続ける上、歯を丈夫にする効果もあるので、再発予防にも優れた治療です。</p>
						<a href="<?php echo esc_url( home_url('/')); ?>end/pulp.html">Read more →</a>
					</div>
				</div>
				<div id="po2">
					<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/po2.jpg" alt="顕微鏡検査による細菌治療"/>
					<div class="poin">
						<h3>口臭・歯周病の細菌除去</h3>
						<p>歯を失う1番の原因である歯周病は「細菌」による感染症です。神戸市中央区の歯科（歯医者）神戸三宮アステオ歯科では、顕微鏡検査を用いて口腔内の細菌の様子を確認し、歯のクリーニングを行う事で歯周病を治す「口腔除菌治療」を取り入れております。</p>
						<a href="perio.html">Read more →</a>
					</div>
				</div>
			</div>
			<?php
			/*
			 * 歯を残す3つの盾ブロック（旧バナー images/three.jpg・threesp.jpg と差し替え）
			 * 専用CSSは css/shield.css（header.php でTOPのときだけ読み込む）。
			 * 旧バナーに戻す場合は、このブロックを消して下記を戻す：
			 * <a href="（home_url）end/method.html"><img src="（テーマ）/images/three.jpg" alt="歯を守る3つの盾" class="pc"/><img src="（テーマ）/images/threesp.jpg" alt="歯を守る3つの盾" class="sp"/></a>
			 */
			?>
			<div class="top-shield" id="three-shields">
				<div class="top-shield__head">
					<p class="top-shield__en">THREE SHIELDS</p>
					<h2 class="top-shield__title">歯を残す <span>3</span>つの盾</h2>
					<p class="top-shield__lead">健康な歯から、神経まで虫歯が達した歯まで。<br><strong>歯の状態に応じた3段階のバリア</strong>で歯を守る、当院<strong>オリジナルプラン</strong>です。</p>
				</div>
				<div class="top-shield__visual" role="img" aria-label="3枚の盾に守られた歯のイラスト">
					<div class="top-shield__panel top-shield__panel--1"></div>
					<div class="top-shield__panel top-shield__panel--2"></div>
					<div class="top-shield__tooth"></div>
					<div class="top-shield__fade-left"></div>
					<div class="top-shield__fade-bottom"></div>
					<div class="top-shield__line"></div>
				</div>
				<div class="top-shield__cards">
					<div class="top-shield__card">
						<p class="top-shield__label">健康な歯をキープしたい</p>
						<div class="top-shield__heading">
							<span class="top-shield__num" aria-hidden="true">1</span>
							<h3 class="top-shield__name">口臭・歯周病除菌外来<small>原因の悪性細菌を除菌する</small></h3>
						</div>
						<p class="top-shield__text">位相差顕微鏡による唾液細菌検査で、お口の中の細菌を専用モニターに映して「見える化」。通常の歯石とりや歯みがきでは取り除きにくい、歯周ポケット内の悪性細菌の除菌をめざします。</p>
						<a class="top-shield__more" href="<?php echo esc_url( home_url('/') ); ?>end/method.html#shield1" title="歯を残す3つの盾：第1のバリア（除菌外来）へ">詳しく見る <span aria-hidden="true">→</span></a>
					</div>
					<div class="top-shield__card">
						<p class="top-shield__label">虫歯になってしまった</p>
						<div class="top-shield__heading">
							<span class="top-shield__num" aria-hidden="true">2</span>
							<h3 class="top-shield__name">MTA・ドックスセメント<small>できるだけ削らず、神経を残す</small></h3>
						</div>
						<p class="top-shield__text">虫歯をある程度取り除いたあと、殺菌作用のあるセメントを虫歯面に置いて治療します。削る量をおさえることで、歯に水分や栄養を届ける神経を守り、歯がもろくなるリスクを減らします。</p>
						<a class="top-shield__more" href="<?php echo esc_url( home_url('/') ); ?>end/method.html#shield2" title="歯を残す3つの盾：第2のバリア（MTA・ドックスセメント）へ">詳しく見る <span aria-hidden="true">→</span></a>
					</div>
					<div class="top-shield__card">
						<p class="top-shield__label">神経まで感染してしまった</p>
						<div class="top-shield__heading">
							<span class="top-shield__num" aria-hidden="true">3</span>
							<h3 class="top-shield__name">抗菌歯根療法<small>根の先まで封鎖し、再発をおさえる</small></h3>
						</div>
						<p class="top-shield__text">歯科用マイクロスコープで細い根の中を確認しながら、精密に洗浄・拡大。ゴムではなく抗菌力のあるセメントを根の先まで隙間なく注入し、細菌が活動する空間を残さないようにします。</p>
						<a class="top-shield__more" href="<?php echo esc_url( home_url('/') ); ?>end/method.html#shield3" title="歯を残す3つの盾：第3のバリア（抗菌歯根療法）へ">詳しく見る <span aria-hidden="true">→</span></a>
					</div>
				</div>
			</div>
		</section>
	</div>
</div>


<?php
/*
 * こんなお悩み・症状はありませんか？（TROUBLE）
 * 専用CSSは css/trouble.css（header.php でTOPのときだけ読み込む）。
 * 画像は images/trouble/ に配置（支給PNGを幅800pxのJPEGへ変換して軽量化）。
 */
?>
<section class="top-trouble" id="symptoms">
	<div class="top-trouble__inner">
		<span class="top-trouble__side-text" aria-hidden="true">TROUBLE</span>

		<div class="top-trouble__heading">
			<h2><span class="top-trouble__line">こんな<span class="top-trouble__accent">お悩み・症状</span>は</span><br>ありませんか？</h2>
		</div>

		<div class="top-trouble__intro">
			<p>歯の痛みや違和感、歯ぐきの腫れなど、気になる症状からご相談ください。<br>それぞれのお悩みに関連する診療内容を、以下から直接ご確認いただけます。</p>
		</div>

		<div class="top-trouble__list">

			<article class="top-trouble__item top-trouble__item--01">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-01-toothache.jpg" alt="歯がずきずき痛むについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯がずきずき痛む</h3></div>
					<p>虫歯や歯の根の炎症などが原因の可能性があります。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>laser-html.html" title="プラズマレーザー治療について見るページへ">虫歯・レーザー治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--02">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-02-sensitive.jpg" alt="冷たい物や甘い物がしみるについてのイメージ" width="800" height="364" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>冷たい物や甘い物がしみる</h3></div>
					<p>虫歯や知覚過敏、詰め物のすき間などが考えられます。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>end/pulp.html" title="神経を残す治療のページへ">神経を残す治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--03">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-03-gums.jpg" alt="歯ぐきの腫れや出血が気になるについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯ぐきの腫れや出血が気になる</h3></div>
					<p>歯周病などによる炎症が関係していることがあります。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>perio.html" title="歯周病治療を見るページへ">歯周病治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--04">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-04-filling.jpg" alt="詰め物・被せ物が取れたについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>詰め物・被せ物が取れた</h3></div>
					<p>詰め物・被せ物の状態を確認し、修復方法をご案内します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>cadcam.html" title="詰め物・被せ物の治療を見るページへ">詰め物・被せ物の治療を見る<span aria-hidden="true">→</span></a>
					<a class="top-trouble__direct top-trouble__direct--secondary" href="<?php echo esc_url( home_url('/')); ?>nometal.html" title="セラミック治療のページへ">セラミック治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--05">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-05-recurring.jpg" alt="何度も同じ歯が痛くなるについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>何度も同じ歯が痛くなる</h3></div>
					<p>過去の根管治療後に再発している可能性があります。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>end/" title="根管治療を見るページへ">根管治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--06">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-06-extraction.jpg" alt="他院で「抜くしかない」と言われたについてのイメージ" width="800" height="364" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>他院で「抜くしかない」と言われた</h3></div>
					<p>抜歯以外に歯を残す方法がないか診査します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>end/" title="精密根管治療を見るページへ">精密根管治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--07">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-07-breath.jpg" alt="口臭やお口の不快感があるについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>口臭やお口の不快感がある</h3></div>
					<p>歯周病や歯垢、細菌バランスの乱れが関係することがあります。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>perio.html" title="歯周病治療を見るページへ">歯周病治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--08">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-08-chewing.jpg" alt="歯を失ってしっかり噛めないについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯を失ってしっかり噛めない</h3></div>
					<p>失った歯の本数や顎の状態に合わせて治療方法を検討します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>implant.html" title="インプラントを見るページへ">インプラントを見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--09">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-09-alignment.jpg" alt="歯並び・噛み合わせが気になるについてのイメージ" width="800" height="364" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯並び・噛み合わせが気になる</h3></div>
					<p>見た目だけでなく噛み合わせも確認しながら矯正方法を検討します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>mouth.html" title="矯正歯科を見るページへ">矯正歯科を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--10">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-10-appearance.jpg" alt="歯の色や形・見た目が気になるについてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯の色や形・見た目が気になる</h3></div>
					<p>歯の位置や噛み合わせに合わせて審美治療の選択肢をご案内します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>nometal.html" title="審美治療を見るページへ">審美治療を見る<span aria-hidden="true">→</span></a>
				</div>
			</article>

			<article class="top-trouble__item top-trouble__item--11">
				<div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/trouble/trouble-11-anxiety.jpg" alt="歯医者が苦手で治療が不安についてのイメージ" width="800" height="600" loading="lazy" decoding="async"></div>
				<div class="top-trouble__item-body">
					<div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯医者が苦手で治療が不安</h3></div>
					<p>痛みへの不安や不明点にも配慮し、丁寧にご説明します。</p>
					<a class="top-trouble__direct" href="<?php echo esc_url( home_url('/')); ?>end/method.html" title="当院の治療方針・歯を残す3つの盾のページへ">痛みに配慮した「歯を残す3つの盾」<span aria-hidden="true">→</span></a>
				</div>
			</article>

		</div>

		<div class="top-trouble__cta">
			<a href="<?php echo esc_url( home_url('/')); ?>net.html" title="WEB予約ページへ">気になる症状を相談する<span aria-hidden="true">→</span></a>
		</div>

	</div>
</section>

<?php
/*
 * CTA（ご予約・ご相談）：お悩みセクションの直後
 * 専用CSSは css/top-cta.css（header.php でTOPのときだけ読み込む）。
 * 配色・書体は「こんなお悩み・症状はありませんか？」(trouble.css) に合わせている。
 */
?>
<section class="top-cta">
	<div class="top-cta__inner">
		<div class="top-cta__heading">
			<p class="top-cta__label">CONTACT</p>
			<h2>気になる症状があれば、<br>まずはご相談ください</h2>
		</div>

		<p class="top-cta__catch">できるだけ削らず、できるだけ抜かず、<br>あなたの歯を守る治療を。</p>

		<div class="top-cta__body">

			<div class="top-cta__panel">
				<p class="top-cta__panel-title">お電話でのご予約・ご相談</p>
				<a class="top-cta__tel" href="tel:0783324182">078-332-4182</a>
				<dl class="top-cta__hours">
					<div class="top-cta__hours-row"><dt>月</dt><dd>10:00-15:00 / 17:00-19:00</dd></div>
					<div class="top-cta__hours-row"><dt>火・水・金</dt><dd>10:00-13:30 / 15:00-19:00</dd></div>
					<div class="top-cta__hours-row"><dt>土</dt><dd>9:00-12:30 / 14:00-18:00</dd></div>
					<div class="top-cta__hours-row"><dt>休診日</dt><dd>木曜・日曜・祝日（祝日のある週は木曜も診療します）</dd></div>
				</dl>
			</div>

			<div class="top-cta__panel">
				<p class="top-cta__panel-title">24時間受付のWEB予約</p>
				<a class="top-cta__btn" href="<?php echo esc_url( home_url('/')); ?>net.html" title="WEB予約ページへ">WEB予約はこちら<span aria-hidden="true">→</span></a>
				<a class="top-cta__btn top-cta__btn--sub" href="<?php echo esc_url( home_url('/')); ?>access.html" title="アクセス・医院情報のページへ">アクセス・医院情報を見る<span aria-hidden="true">→</span></a>
				<p class="top-cta__access">JR三ノ宮駅西口から徒歩30秒<br>各線神戸三宮駅からもすぐ</p>
			</div>

		</div>
	</div>
</section>
<?php
/*
 * 医院理念・院長メッセージ（CTAの直後、「選ばれる3つの理由」の前）
 * 専用CSSは css/top-philosophy.css。ブロック直前で読み込む（このTOPのときだけ）。
 */
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&amp;family=Noto+Serif+JP:wght@500;700&amp;display=swap">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/top-philosophy.css?v=20261210">
<!-- ==============================
  Philosophy / 医院理念
============================== -->
<section class="top-philosophy" id="philosophy"><div class="top-philosophy__inner">
<div class="top-philosophy__text">
<div class="top-philosophy__head"><p class="top-philosophy__label" aria-hidden="true">Philosophy</p><h2 class="top-philosophy__title">理念</h2></div>
<p class="top-philosophy__catch">いつまでも「虫歯のない綺麗な歯並び」と<br>「正しい噛み合わせ」が保てる幸せを。</p>
<p>虫歯を詰めるのも歯科医ですが、“健康は笑顔づくりのお手伝い”をさせていただくのも歯科医の努めだと常日頃より考えております。歯は自然に治ることがありません。悪くなってから治療を重ねるよりも、あらかじめメンテナンスや予防に取り組むことが大切だと考えています。</p>
<p>むし歯や歯周病が大きくなる前から、定期的なチェックとクリーニングで健康な状態を保つことで、早めに変化に気づき、歯を削る量や通院の回数・費用の負担も抑えやすくなります。</p>
<p>「80歳になっても自分の歯を20本残す」ことを目標に、治療だけでなく、治療後の予防ケアまで通して健康な笑顔を支えます。</p>
<a class="top-philosophy__link" href="https://kobe-asteo.com/policy.html" title="医院理念のページへ">医院理念を詳しく見る <span aria-hidden="true">→</span></a>
</div>
<figure class="top-philosophy__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior05.webp" alt="神戸三宮アステオ歯科 診療台（診療室）" loading="lazy"></figure>
</div></section>
<!-- ==============================
  Doctor Message / 院長メッセージ・紹介
============================== -->
<section class="top-dmsg" id="doctor-message"><div class="top-dmsg__inner">
<figure class="top-dmsg__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/doctor.webp" alt="神戸三宮アステオ歯科 院長 牛嶋 貫登（白衣着用）" loading="lazy"></figure>
<div class="top-dmsg__text">
<div class="top-dmsg__head"><p class="top-dmsg__label" aria-hidden="true">Doctor Message</p></div>
<p class="top-dmsg__name"><span>院長</span>牛嶋 貫登</p>
<p class="top-dmsg__body">患者さまのご希望やお口の状態を丁寧に伺い、治療方法と費用をご説明したうえで、納得して選んでいただくことを大切にしています。お口の状態は一人ひとり異なります。だからこそ、カウンセリングから診断、治療まで院長が一貫して担当し、治療方針を共有しながら進めていきます。<br>大阪歯科大学附属病院の歯科麻酔科で学んだ経験を活かし、痛みや不安に配慮した治療を心がけています。大切な天然の歯をできるだけ長く残すために、歯科用CTとマイクロスコープを用いた精密な診断・治療に取り組み、治療後のメンテナンスまで責任を持って支えていきます。</p>
<dl class="top-dmsg__career"><div class="top-dmsg__row"><dt>経歴</dt><dd>松本歯科大学卒業／大阪歯科大学附属病院 歯科麻酔科勤務／神戸三宮アステオ歯科 移転開院</dd></div></dl>
<a class="top-dmsg__link" href="https://kobe-asteo.com/staff.html" title="院長紹介ページへ">担当医について詳しく見る <span aria-hidden="true">→</span></a>
</div>
</div></section>
<div class="inner" id="policy">
	<section>

		<div id="policyt">
			<div class="contents">
				<div class="txt">
					<h2>神戸三宮アステオ歯科が<br class="sp">選ばれる３つの理由</h2>
					<p>神戸市中央区の歯科（歯医者）神戸三宮アステオ歯科では、多角的に診断をするため、様々な設備を揃えており、検査データを基に、専門的なことも含めて分かりやすくかみ砕きながら、お一人お一人の患者様に説明をするように心がけ、最適な歯科治療を提供するようにしおります。<br>
					「健康な笑顔づくりのために、歯科医療を通して出来る限りのことをしていきたい。」そんな強い思いを持ち、歯科治療にあたっていきます。</p>
				</div>
			</div>
		</div>

		<div id="pol1">
			<div class="contents">
				<div class="up polr">
					<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/pol1-2.png" alt="マイクロスコープ＆CT完備"/>
				</div>
				<div class="up poll">
					<h3>マイクロスコープ＆CT完備</h3>
					<p>神戸市中央区の歯科（歯医者）神戸三宮アステオ歯科では、視野を最大21倍まで拡大するマイクロスコープや、3D画像や頭部全体のレントゲンも撮影できる歯科用CTなどを導入し、万全の歯科医療体制を整えております。</p>
					<a href="info.html">read more</a>
				</div>
			</div>
		</div>

		<div id="pol2">
			<div class="contents">
				<div class="up polr">
					<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/pol2-2.png" alt="三宮駅から好アクセス"/>
				</div>
				<div class="up poll">
					<h3>各線三宮駅から好アクセス</h3>
					<p>神戸三宮アステオ歯科は、<strong>JR三ノ宮駅の西口改札から徒歩1分</strong>。また、阪急・阪神 神戸三宮駅、ポートライナー三宮駅よりすぐの通いやすい立地にある歯科医院です。</p>
					<a href="access.html">read more</a>
				</div>
			</div>
		</div>

		<div id="pol3">
			<div class="contents">
				<div class="up polr">
					<img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/pol3.png" alt="万全の感染症対策"/>
				</div>
				<div class="up poll">
					<h3>万全の感染症対策</h3>
					<p>院内感染の恐怖から患者様をお守りするために、神戸三宮アステオ歯科では『理想の衛生環境』をとことん追求し、世界基準の滅菌・消毒システムを採用している歯科医院（歯医者）です。</p>
					<a href="mekkin.html">read more</a>
				</div>
			</div>
		</div>

	</section>
</div>


<div class="inner" id="beauty">
	<div class="contents">

		<section>

			<div id="bele">
				<h3>三宮で白く美しい歯を</h3>
				<p>三宮駅すぐの当院では、歯を美しく、そして白くする審美的歯科治療にも力を入れております。<br class="sp">ホワイトニングは、薬剤を用い歯を白くすることができ、歯を削ったりする必要性がありません。<br class="sp">また、どうしても削らないとダメな症例でもダイレクトボンディングという審美的歯科治療にて、歯に直接歯科用レジンを用い、歯の形の修正や古い詰め物を綺麗に治したり、前歯のすきっ歯の隙間を埋めたりすることも可能です。それら以外にも簡易的に前歯の歯並びを整えたり綺麗にすることができるラミネートべニアやセラミック治療にも対応しております。<br>
				そして、当院ではCAD/CAM冠＝ハイブリッドレジンにて、保険診療で白い歯への治療にも対応しております。三宮で歯を白く綺麗にされたい方は、是非、神戸三宮アステオ歯科へご来院ください。</p>
			</div>
			<div id="beri">
				<ul>
					<li><a href="<?php echo esc_url( home_url('/')); ?>end/pulp.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb7.png" alt="神経を残す治療（ドックスベスト）"/></a></li>
					<li><a href="nometal.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb2.png" alt="オールセラミック"/></a></li>
					<li><a href="laminate.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb8.png" alt="ラミネートべニア"/></a></li>
					<li><a href="direct.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb4.png" alt="ダイレクトボンディング"/></a></li>
					<li><a href="white.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb5.png" alt="ホワイトニング"/></a></li>
					<li><a href="mouth.html"><img decoding="async" src="<?php echo get_template_directory_uri(); ?>/images/beb6.png" alt="マウスピース矯正"/></a></li>
				</ul>
			</div>

		</section>

	</div>
</div>

<div class="inner" id="list">
<div class="contents">
  <h2 class="fontmin">診療案内</h2>
<section id="listin">
  <ul>
    <a href="perio.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li3-2.jpg);">
      <div class="liin">
        <h4>口腔除菌療法</h4>
      </div>
    </li>
    </a>
    <a href="gishi.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li4-2.jpg);">
      <div class="liin">
        <h4>特殊入れ歯</h4>
      </div>
    </li>
    </a>
    <a href="end/">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li5-2.jpg);">
      <div class="liin">
        <h4>根管治療</h4>
      </div>
    </li>
    </a>
    <a href="child.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li6-2.jpg);">
      <div class="liin">
        <h4>小児歯列矯正</h4>
      </div>
    </li>
    </a>
    <a href="implant.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li7-2.jpg);">
      <div class="liin">
        <h4>インプラント</h4>
      </div>
    </li>
    </a>
    <a href="all.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li9.jpg);">
      <div class="liin">
        <h4>All on 4・6</h4>
      </div>
    </li>
    </a>
    <a href="invisible.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li10.jpg);">
      <div class="liin">
        <h4>見えない矯正</h4>
      </div>
    </li>
    </a>
    <a href="zirconia.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li11-2.jpg);">
      <div class="liin">
        <h4>ｼﾞﾙｺﾆｱｲﾝﾌﾟﾗﾝﾄ</h4>
      </div>
    </li>
    </a>
    <a href="geka.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li17.jpg);">
      <div class="liin">
        <h4>口腔外科</h4>
      </div>
    </li>
    </a>
    <a href="miracle.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li18.jpg);">
      <div class="liin">
        <h4>ミラクルデンチャー</h4>
      </div>
    </li>
    </a>
    <a href="jaw.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li19.jpg);">
      <div class="liin">
        <h4>顎関節症・歯ぎしりetc</h4>
      </div>
    </li>
    </a>
    <a href="prevention.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li21-2.jpg);">
      <div class="liin">
        <h4>予防歯科</h4>
      </div>
    </li>
    </a>
    <a href="amalgam.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li23.jpg);">
      <div class="liin">
        <h4>アマルガム除去</h4>
      </div>
    </li>
    </a>
	<a href="cadcam.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li_cad.jpg);">
      <div class="liin">
        <h4>CAD/CAM</h4>
      </div>
    </li>
    </a>
    <a href="list.html">
    <li style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/li16.jpg);">
      <div class="liin">
        <h4>診療案内一覧</h4>
      </div>
    </li>
    </a>
  </ul>
</section>

</div>
</div>


<?php
/*
 * CTA（ご予約・ご相談）：ページ下部（診療案内の直後）
 * 専用CSSは css/top-cta.css（header.php でTOPのときだけ読み込む）。
 * 配色・書体は「こんなお悩み・症状はありませんか？」(trouble.css) に合わせている。
 */
?>
<section class="top-cta" id="contact">
	<div class="top-cta__inner">
		<div class="top-cta__heading">
			<p class="top-cta__label">CONTACT</p>
			<h2>三宮で歯医者をお探しなら、<br>神戸三宮アステオ歯科へ</h2>
		</div>

		<p class="top-cta__catch">土曜日も診療しています。<br>まずはお気軽にご連絡ください。</p>

		<div class="top-cta__body">

			<div class="top-cta__panel">
				<p class="top-cta__panel-title">お電話でのご予約・ご相談</p>
				<a class="top-cta__tel" href="tel:0783324182">078-332-4182</a>
				<dl class="top-cta__hours">
					<div class="top-cta__hours-row"><dt>月</dt><dd>10:00-15:00 / 17:00-19:00</dd></div>
					<div class="top-cta__hours-row"><dt>火・水・金</dt><dd>10:00-13:30 / 15:00-19:00</dd></div>
					<div class="top-cta__hours-row"><dt>土</dt><dd>9:00-12:30 / 14:00-18:00</dd></div>
					<div class="top-cta__hours-row"><dt>休診日</dt><dd>木曜・日曜・祝日（祝日のある週は木曜も診療します）</dd></div>
				</dl>
			</div>

			<div class="top-cta__panel">
				<p class="top-cta__panel-title">24時間受付のWEB予約</p>
				<a class="top-cta__btn" href="<?php echo esc_url( home_url('/')); ?>net.html" title="WEB予約ページへ">WEB予約はこちら<span aria-hidden="true">→</span></a>
				<a class="top-cta__btn top-cta__btn--sub" href="<?php echo esc_url( home_url('/')); ?>access.html" title="アクセス・医院情報のページへ">アクセス・医院情報を見る<span aria-hidden="true">→</span></a>
				<p class="top-cta__access">JR三ノ宮駅西口から徒歩30秒<br>各線神戸三宮駅からもすぐ</p>
			</div>

		</div>
	</div>
</section>
<!--<div class="inner" id="column">
<div class="contents">
  <h2 class="fontmin">歯のコラム</h2>
  [code file="column"]
<a href="/category/column/" class="culs">コラム一覧へ</a>
</div>
</div>-->



<p></p>
<?php
get_footer();
