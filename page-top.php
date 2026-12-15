<?php
/* Template Name: TOP（公開中） */
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-RGT1HS7RPB"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-RGT1HS7RPB');
    </script>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-W77CSS42');</script>
    <!-- End Google Tag Manager -->
    <!-- Microsoft Clarity（プロジェクトID xj58bjyqfz）は GTM-W77CSS42 の
         「Microsoft Clarity - Official」タグ（All Pages）で配信しているため、
         ここには直書きしない（2026-10-22にGTMへ一本化）。 -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Noto+Serif+JP:wght@500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/top-test.css">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/img/favicon.ico" type="image/x-icon">

    <!-- ファーストビュー（画像5枚スライド）用 -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/jquery.bxslider.css">
    <style>
        /* ファーストビュー（画像5枚スライド） */
        .slider {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .slider .bxslider picture {
            display: block;
        }

        /* width/height属性で縦横比を確保し、読み込み時のガタつきを防ぐ */
        .slider .bxslider img {
            display: block;
            width: 100%;
            height: auto;
            margin: 0 auto;
        }

        /* ▼2026-10-22追加：Safari・iPadでのFV表示崩れ対策
           (1) bxSliderはJSが動くまでスライドを隠さないため、初期状態では5枚のliが
               そのまま縦に並んで表示される。Safariはスクリプト実行や画像デコードが
               Chromeより遅れることがあり、その間だけ「画像が縦積み＝隙間だらけ」に見える。
               JSが何らかの理由で動かなかった場合は、その状態のまま固定されてしまう。
               初期化後はbxSliderがli要素へinline styleで表示を制御するため、
               下の指定はinline styleに上書きされて無効になる（スライド動作に影響しない）。 */
        .slider .bxslider>li {
            display: none;
        }

        .slider .bxslider>li:first-child {
            display: block;
        }

        /* (2) bxSliderは画像の読み込みを待たずに .bx-viewport の高さを計算し、
               inline style で固定する。Safariでデコードが間に合わないと実際より低い
               高さで固定され、「画像の下が切れる」状態になる。
               CSS側で画像の縦横比から高さを確保し、誤った固定値を上書きする。 */
        .slider .bx-viewport {
            height: auto !important;
            aspect-ratio: 2 / 1;
        }

        .slider .bxslider img {
            aspect-ratio: 2 / 1;
            object-fit: cover;
        }

        /* SP用画像（640×710）に切り替わる幅では縦横比も合わせる */
        @media (max-width: 480px) {
            .slider .bx-viewport {
                aspect-ratio: 640 / 710;
            }

            .slider .bxslider img {
                aspect-ratio: 640 / 710;
            }
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php wp_head(); ?>
    <script type="application/ld+json">
{
 "@context":"http://schema.org",
 "@type":"Dentist",
 "@id":"https://kobe-asteo.com/#dentist",
 "name":"神戸三宮アステオ歯科",
 "address":{
  "@type":"PostalAddress",
  "streetAddress":"中央区三宮町1-7-19 北星ビル5F",
  "addressLocality":"神戸市",
  "addressRegion":"兵庫県",
  "postalCode":"650-0021",
  "addressCountry":"JP"
 },
 "geo":{
  "@type":"GeoCoordinates",
  "latitude":"34.69300410807718",
  "longitude":"135.1940811092519"
 },
 "telephone":"+81-78-332-4182",
 "openingHoursSpecification":[
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Monday"],
   "opens":"10:00",
   "closes":"15:00"
  },
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Tuesday", "Wednesday", "Friday"],
   "opens":"10:00",
   "closes":"13:30"
  },
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Saturday"],
   "opens":"9:00",
   "closes":"12:30"
  },
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Monday"],
   "opens":"17:00",
   "closes":"19:00"
  },
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Tuesday", "Wednesday", "Friday"],
   "opens":"15:00",
   "closes":"19:00"
  },
  {
   "@type":"OpeningHoursSpecification",
   "dayOfWeek":["Saturday"],
   "opens":"14:00",
   "closes":"18:00"
  }
 ],
 "image":"https://kobe-asteo.com/wp-content/themes/kobe-asteo/images/logo.png",
 "url":"https://kobe-asteo.com/"
}
</script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "@id": "https://kobe-asteo.com/#director",
  "name": "牛嶋 貫登",
  "url": "https://kobe-asteo.com/staff.html",
  "jobTitle": "院長",
  "worksFor": {"@id": "https://kobe-asteo.com/#dentist"},
  "alumniOf": {"@type": "CollegeOrUniversity", "name": "松本歯科大学"},
  "description": "松本歯科大学卒業。大阪歯科大学附属病院 麻酔科、アップル歯科、しげなが歯科、うしじま歯科クリニックでの勤務を経て、灘ステーション歯科・矯正歯科を開院。三宮京町デンタルオフィスへの移転を経て、神戸三宮アステオ歯科として移転開院。"
}
</script>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W77CSS42" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- ==============================
  ヘッダーメニュー
============================== -->
    <header class="asteo-header">
        <div class="asteo-header__inner">

            <div class="asteo-header__top">
                <div class="asteo-header__logo">
                    <a href="/">
                        <img src="https://kobe-asteo.com/wp-content/themes/kobe-asteo/images/logo.png" alt="神戸三宮アステオ歯科">
                    </a>
                </div>

                <div class="asteo-header__info">
                    <a href="tel:0783324182" class="asteo-header__tel">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>078-332-4182</span>
                    </a>

                    <a href="https://kobe-asteo.com/net.html" class="asteo-header__reserve">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        <span>24時間WEB予約</span>
                    </a>
                </div>

                <button class="asteo-header__hamburger" type="button" aria-label="メニューを開く">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <nav class="asteo-header__nav" aria-label="グローバルナビゲーション">
                <ul>
                    <li>
                        <a href="/">
                            <span>HOME</span>
                            <small>ホーム</small>
                        </a>
                    </li>
                    <li class="asteo-header__nav-item asteo-header__nav-item--has-dropdown">
                        <a href="https://kobe-asteo.com/info.html" class="asteo-header__nav-link js-dropdown-toggle"
                            aria-expanded="false">
                            <span>クリニック紹介</span>
                            <small>CLINIC</small>
                        </a>

                        <div class="asteo-header__dropdown">
                            <ul class="asteo-header__dropdown-list">
                                <li><a href="https://kobe-asteo.com/info.html">クリニック紹介</a></li>
                                <li><a href="https://kobe-asteo.com/policy.html">医院理念</a></li>
                                <li><a href="https://kobe-asteo.com/staff.html">院長紹介</a></li>
                                <li><a href="https://kobe-asteo.com/mekkin.html">滅菌対策</a></li>
                                <li><a href="https://kobe-asteo.com/first.html">初めて受診されるお子様の保護者様へ</a></li>
                                <li><a href="https://kobe-asteo.com/rec.html">求人情報</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="asteo-header__nav-item asteo-header__nav-item--has-dropdown">
                        <a href="javascript:void(0);" class="asteo-header__nav-link js-dropdown-toggle"
                            aria-expanded="false">
                            <span>診療メニュー</span>
                            <small>MENU</small>
                        </a>

                        <div class="asteo-header__dropdown">
                            <ul class="asteo-header__dropdown-list">
                                <li><a href="https://kobe-asteo.com/laser-html.html">プラズマレーザー治療</a></li>
                                <li><a href="https://kobe-asteo.com/end/">根管治療</a></li>
                                <li><a href="https://kobe-asteo.com/perio.html">口腔除菌治療</a></li>
                                <li><a href="https://kobe-asteo.com/prevention.html">予防歯科</a></li>
                                <li><a href="https://kobe-asteo.com/gishi.html">入れ歯（義歯）</a></li>
                                <li><a href="https://kobe-asteo.com/miracle.html">ミラクルデンチャー</a></li>
                                <li><a href="https://kobe-asteo.com/mouth.html">マウスピース矯正</a></li>
                                <li><a href="https://kobe-asteo.com/child.html">小児歯列矯正</a></li>
                                <li><a href="https://kobe-asteo.com/invisible.html">見えない矯正</a></li>
                                <li><a href="https://kobe-asteo.com/nometal.html">セラミック治療</a></li>
                                <li><a href="https://kobe-asteo.com/white.html">ホワイトニング</a></li>
                                <li><a href="https://kobe-asteo.com/laminate.html">ラミネートベニア</a></li>
                                <li><a href="https://kobe-asteo.com/direct.html">ダイレクトボンディング</a></li>
                                <li><a href="https://kobe-asteo.com/implant.html">インプラント</a></li>
                                <li><a href="https://kobe-asteo.com/all.html">All on 4・6</a></li>
                                <li><a href="https://kobe-asteo.com/zirconia.html">ジルコニアインプラント</a></li>
                                <li><a href="https://kobe-asteo.com/geka.html">口腔外科</a></li>
                                <li><a href="https://kobe-asteo.com/jaw.html">顎関節症・歯ぎしり</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="asteo-header__nav-item asteo-header__nav-item--has-dropdown">
                        <a href="https://kobe-asteo.com/end/" class="asteo-header__nav-link js-dropdown-toggle"
                            aria-expanded="false">
                            <span>根管治療</span>
                            <small>ROOT</small>
                        </a>

                        <div class="asteo-header__dropdown">
                            <ul class="asteo-header__dropdown-list">
                                <li><a href="https://kobe-asteo.com/end/">根管治療</a></li>
                                <li><a href="https://kobe-asteo.com/end/root.html">根管治療とは</a></li>
                                <li><a href="https://kobe-asteo.com/end/root-flow.html">根管治療の流れとは</a></li>
                                <li><a href="https://kobe-asteo.com/end/equipment.html">根管治療で使用する器具・設備</a></li>
                                <li><a href="https://kobe-asteo.com/end/root-price.html">根管治療の費用について</a></li>
                                <li><a href="https://kobe-asteo.com/end/root-case.html">根管治療症例一覧</a></li>
                                <li><a href="https://kobe-asteo.com/end/pulp.html">神経を残す治療</a></li>
                                <li><a href="https://kobe-asteo.com/end/referral.html">医療機関の方へ</a></li>
                                <li><a href="https://kobe-asteo.com/end/method.html">歯を残す考え方（3つの盾）</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="asteo-header__nav-item asteo-header__nav-item--has-dropdown">
                        <a href="https://kobe-asteo.com/end/root-case.html"
                            class="asteo-header__nav-link js-dropdown-toggle" aria-expanded="false">
                            <span>症例一覧</span>
                            <small>CASE</small>
                        </a>

                        <div class="asteo-header__dropdown">
                            <ul class="asteo-header__dropdown-list">
                                <li><a href="https://kobe-asteo.com/end/root-case.html">根管治療症例一覧</a></li>
                                <li><a href="https://kobe-asteo.com/aesthetic-case.html">審美歯科症例一覧</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="https://kobe-asteo.com/price.html">
                            <span>料金表</span>
                            <small>PRICE</small>
                        </a>
                    </li>
                    <li>
                        <a href="https://kobe-asteo.com/access.html">
                            <span>アクセス</span>
                            <small>ACCESS</small>
                        </a>
                    </li>
                    <li>
                        <a href="https://kobe-asteo.com/category/column">
                            <span>コラム一覧</span>
                            <small>COLUMN</small>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>
    </header>

    <!-- ==============================
  First View / ファーストビュー
============================== -->
<h1 class="u-visually-hidden">三宮の歯医者・歯科｜神戸三宮アステオ歯科【JR三ノ宮駅徒歩30秒】</h1>
<div class="slider">
	<ul class="bxslider">
		<li>
			<picture>
				<source media="(max-width: 480px)" srcset="<?php echo get_template_directory_uri(); ?>/imgs/s1-6sp.jpg" width="640" height="710">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/s1-6.jpg" alt="神戸三宮駅すぐの歯科（歯医者）神戸三宮アステオ歯科" width="2000" height="1000" fetchpriority="high">
			</picture>
		</li>
		<li>
			<picture>
				<source media="(max-width: 480px)" srcset="<?php echo get_template_directory_uri(); ?>/imgs/s2-2sp.jpg" width="640" height="710">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/s2-2.jpg" alt="歯を守る3つのメソッド" width="2000" height="1000">
			</picture>
		</li>
		<li>
			<picture>
				<source media="(max-width: 480px)" srcset="<?php echo get_template_directory_uri(); ?>/imgs/s7-2sp.jpg" width="640" height="710">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/s7-2.jpg" alt="三宮 マイクロスコープ根管治療・メタルフリー治療" width="2000" height="1000">
			</picture>
		</li>
		<li>
			<picture>
				<source media="(max-width: 480px)" srcset="<?php echo get_template_directory_uri(); ?>/imgs/s6-2sp.jpg" width="640" height="710">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/s6-2.jpg" alt="三宮を一望できる歯医者" width="2000" height="1000">
			</picture>
		</li>
		<li>
			<picture>
				<source media="(max-width: 480px)" srcset="<?php echo get_template_directory_uri(); ?>/imgs/s3sp.jpg" width="640" height="710">
				<img src="<?php echo get_template_directory_uri(); ?>/imgs/s3.jpg" alt="三宮 ドックスベスト治療・口腔内除菌療法" width="2000" height="1000">
			</picture>
		</li>
	</ul>
</div>
<!-- ==============================
  Information / ACCESS
============================== -->
<section class="top-information">
        <div class="top-information__inner">

            <!-- 左：アクセス画像 -->
            <div class="top-information__visual">

                <p class="top-information__vertical-title">
                    Information
                </p>

                <div class="top-information__photo-main">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/top/information01.webp" alt="三宮駅前" loading="lazy">
                    <span class="top-information__caption">
                        三宮駅前
                    </span>
                </div>

                <div class="top-information__photo-sub">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/top/information03.webp" alt="JR三ノ宮駅 西口改札" loading="lazy">
                    <span class="top-information__caption">
                        JR三ノ宮駅 西口改札
                    </span>
                </div>

            </div>


            <!-- 右：アクセス情報 -->
            <div class="top-information__content">

                <p class="top-information__label">
                    ACCESS
                </p>

                <h2 class="top-information__title">JR三ノ宮駅徒歩30秒・平日19時までの通いやすい歯科医院</h2>

                <p class="top-information__lead">
                    JR三ノ宮駅西口から徒歩30秒。各線三宮駅からもアクセスしやすく、
                    お仕事帰りやお買い物の合間にも通いやすい立地です。
                </p>

                <div class="top-information__list">

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                「<span class="asteo-em">JR三ノ宮駅</span>」西口から徒歩30秒
                            </p>
                            <small>
                                ※各線三宮駅からもアクセスできます
                            </small>
                        </div>
                    </div>

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                平日は「<span class="asteo-em">夜19時</span>」まで診療
                            </p>
                        </div>
                    </div>

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                「<span class="asteo-em">土曜日</span>」も受診OK
                            </p>
                        </div>
                    </div>

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                「<span class="asteo-em">半個室</span>」の<br class="sp_only">診療室・カウンセリングルームあり
                            </p>
                        </div>
                    </div>

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                「<span class="asteo-em">バリアフリー</span>」<br class="sp_only">車椅子・ベビーカーのままチェアサイドへ
                            </p>
                        </div>
                    </div>

                    <div class="top-information__item">
                        <span class="top-information__check"></span>
                        <div>
                            <p>
                                「<span class="asteo-em">マイクロスコープ・歯科用CT</span>」完備
                            </p>
                            <small>
                                ※駐車場はございません。近隣の駐車場をご利用ください
                            </small>
                        </div>
                    </div>

                </div>

                <p class="top-information__message">
                    患者さま一人ひとりに寄り添い、<br class="sp_only">安心して通える歯科医院を目指しています。
                </p>

            </div>

        </div>
    </section>
<!-- ==============================
  First Choice / 初診前のご案内
============================== -->
<section aria-labelledby="asteo-fv-guide-title" class="asteo-fv-guide">
<div class="asteo-fv-guide__inner">
<!-- =====================================================
      導入
    ====================================================== -->
<div class="asteo-fv-guide__intro">
<p class="asteo-fv-guide__area">
        三宮・三ノ宮駅周辺で
        <br class="asteo-fv-guide__area-br"/>
        歯医者をお探しの方へ
      </p>
<!-- ===================================================
        比較検討ユーザーの不安・希望
      ==================================================== -->
<div class="asteo-fv-guide__concerns">
<p class="asteo-fv-guide__concern">
          治療の
          <span>痛み</span>
          が不安な方へ
        </p>
<p class="asteo-fv-guide__concern">
          できるだけ歯を
          <span>削りたくない</span>
          方へ
        </p>
<p class="asteo-fv-guide__concern">
          できれば歯を
          <span>抜きたくない</span>
          方へ
        </p>
</div>
<!-- ===================================================
        メインメッセージ
      ==================================================== -->
<h2 class="asteo-fv-guide__title" id="asteo-fv-guide-title"><span>初めての受診でも、</span><span>納得して治療を選んでいただくために</span></h2>
<!-- PC説明 -->
<p class="asteo-fv-guide__lead asteo-fv-guide__lead--pc">
        精密な診断をもとに、お口の状態や治療の選択肢を丁寧にご説明します。<br/>
        治療内容・費用・どんなスタッフがいるのかも、ご来院前にご確認いただけます。
      </p>
<!-- SP説明 -->
<p class="asteo-fv-guide__lead asteo-fv-guide__lead--sp">
<span>精密な診断をもとに、お口の状態や</span>
<span>治療の選択肢を丁寧にご説明します。</span>
</p>
</div>
<!-- =====================================================
      行動導線
    ====================================================== -->
<div class="asteo-fv-guide__navigation">
<!-- ===================================================
        WEB予約：主CTA
      ==================================================== -->
<a class="asteo-fv-guide__reserve" href="https://kobe-asteo.com/net.html" title="WEB予約ページへ">
<span aria-hidden="true" class="asteo-fv-guide__reserve-icon">
<svg viewbox="0 0 24 24">
<rect height="15" rx="1.5" width="17" x="3.5" y="5.5"></rect>
<path d="M7 3.5v4"></path>
<path d="M17 3.5v4"></path>
<path d="M3.5 10h17"></path>
</svg>
</span>
<span class="asteo-fv-guide__reserve-copy">
<span class="asteo-fv-guide__reserve-kicker">
            受診をご希望の方へ
          </span>
<span class="asteo-fv-guide__reserve-title">
            WEBで予約希望を送る
          </span>
<span class="asteo-fv-guide__reserve-note">
            ご希望の日時をフォームから送信
          </span>
</span>
<span aria-hidden="true" class="asteo-fv-guide__reserve-arrow">
          →
        </span>
</a>
<!-- ===================================================
        比較検討中の確認導線
      ==================================================== -->
<div class="asteo-fv-guide__subnav">
<!-- SPのみ表示 -->
<p class="asteo-fv-guide__subnav-title">
          ご来院前に確認できます
        </p>
<!-- =================================================
          治療費
        ================================================== -->
<a class="asteo-fv-guide__subitem" href="https://kobe-asteo.com/price.html" title="治療費・料金表を見る">
<span aria-hidden="true" class="asteo-fv-guide__subicon">
<svg viewbox="0 0 24 24">
<rect height="17" rx="1.5" width="14" x="5" y="3.5"></rect>
<path d="M8 8h8"></path>
<path d="M8 12h8"></path>
<path d="M8 16h5"></path>
</svg>
</span>
<span class="asteo-fv-guide__subcopy">
<span class="asteo-fv-guide__sub-kicker">
              費用を確認してから決めたい方へ
            </span>
<span class="asteo-fv-guide__sub-title">
              治療費・料金を見る
            </span>
</span>
<span aria-hidden="true" class="asteo-fv-guide__sub-arrow">
            →
          </span>
</a>
<!-- =================================================
          スタッフ紹介
        ================================================== -->
<a class="asteo-fv-guide__subitem" href="https://kobe-asteo.com/staff.html" title="スタッフ紹介を見る">
<span aria-hidden="true" class="asteo-fv-guide__subicon">
<svg viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.4"></circle>
<path d="M5.5 20
                   C6 15.8 8.5 13.6 12 13.6
                   C15.5 13.6 18 15.8 18.5 20"></path>
</svg>
</span>
<span class="asteo-fv-guide__subcopy">
<span class="asteo-fv-guide__sub-kicker">
              どんな先生・スタッフがいるか知りたい方へ
            </span>
<span class="asteo-fv-guide__sub-title">
              スタッフ紹介を見る
            </span>
</span>
<span aria-hidden="true" class="asteo-fv-guide__sub-arrow">
            →
          </span>
</a>
</div>
</div>
</div>
</section>
<!-- ==============================
  Trouble / お悩み・症状
============================== -->
<section class="top-trouble" id="symptoms"><div class="top-trouble__inner">
<span class="top-trouble__side-text" aria-hidden="true">TROUBLE</span>
<div class="top-trouble__heading"><h2><span class="top-trouble__line">こんな<span class="top-trouble__accent">お悩み・症状</span>は</span><br>ありませんか？</h2></div>
<div class="top-trouble__intro"><p>歯の痛みや違和感、歯ぐきの腫れなど、気になる症状からご相談ください。<br>それぞれのお悩みに関連する診療内容を、以下から直接ご確認いただけます。</p></div>
<div class="top-trouble__list"><article class="top-trouble__item top-trouble__item--01">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Tooth problems - toothache.png" alt="歯がずきずき痛むについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯がずきずき痛む</h3></div>
    <p>虫歯や歯の根の炎症などが原因の可能性があります。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/laser-html.html" title="プラズマレーザー治療について見るページへ">虫歯・レーザー治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--02">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Tooth problems Sensitive teeth.png" alt="冷たい物や甘い物がしみるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>冷たい物や甘い物がしみる</h3></div>
    <p>虫歯や知覚過敏、詰め物のすき間などが考えられます。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/docs.html" title="虫歯治療を見るページへ">虫歯治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--03">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Dental problems Swollen gums.png" alt="歯ぐきの腫れや出血が気になるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯ぐきの腫れや出血が気になる</h3></div>
    <p>歯周病などによる炎症が関係していることがあります。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/perio.html" title="歯周病治療を見るページへ">歯周病治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--04">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Dental problem Filling fell out..png" alt="詰め物・被せ物が取れたについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>詰め物・被せ物が取れた</h3></div>
    <p>詰め物・被せ物の状態を確認し、修復方法をご案内します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/nometal.html" title="セラミック治療のページへ">セラミック治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--05">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Tooth problems recurring pain.png" alt="何度も同じ歯が痛くなるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>何度も同じ歯が痛くなる</h3></div>
    <p>過去の根管治療後に再発している可能性があります。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/end/" title="根管治療を見るページへ">根管治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--06">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Dental problems Tooth extraction.png" alt="他院で「抜くしかない」と言われたについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>他院で「抜くしかない」と言われた</h3></div>
    <p>抜歯以外に歯を残す方法がないか診査します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/end/" title="精密根管治療を見るページへ">精密根管治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--07">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Dental problems, bad breath.png" alt="口臭やお口の不快感があるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>口臭やお口の不快感がある</h3></div>
    <p>歯周病や歯垢、細菌バランスの乱れが関係することがあります。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/perio.html" title="歯周病治療を見るページへ">歯周病治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--08">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Unable to chew properly due to tooth loss.png" alt="歯を失ってしっかり噛めないについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯を失ってしっかり噛めない</h3></div>
    <p>失った歯の本数や顎の状態に合わせて治療方法を検討します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/implant.html" title="インプラントを見るページへ">インプラントを見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--09">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Concerned about tooth alignment or bite.png" alt="歯並び・噛み合わせが気になるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯並び・噛み合わせが気になる</h3></div>
    <p>見た目だけでなく噛み合わせも確認しながら矯正方法を検討します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/mouth.html" title="矯正歯科を見るページへ">矯正歯科を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--10">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Tooth color, shape, and appearance.png" alt="歯の色や形・見た目が気になるについてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯の色や形・見た目が気になる</h3></div>
    <p>歯の位置や噛み合わせに合わせて審美治療の選択肢をご案内します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/nometal.html" title="審美治療を見るページへ">審美治療を見る<span aria-hidden="true">→</span></a></div>
    </article><article class="top-trouble__item top-trouble__item--11">
    <div class="top-trouble__item-image"><img src="<?php echo get_template_directory_uri(); ?>/images/top/Dental problems; anxiety about treatment..png" alt="歯医者が苦手で治療が不安についてのイメージ" loading="lazy"></div>
    <div class="top-trouble__item-body"><div class="top-trouble__item-title"><span class="top-trouble__check" aria-hidden="true"></span><h3>歯医者が苦手で治療が不安</h3></div>
    <p>痛みへの不安や不明点にも配慮し、丁寧にご説明します。</p><a class="top-trouble__direct" href="https://kobe-asteo.com/end/method.html" title="当院の治療方針・歯を残す3つの盾のページへ">痛みに配慮した「歯を残す3つの盾」<span aria-hidden="true">→</span></a></div>
    </article></div>
<div class="top-trouble__cta"><a href="https://kobe-asteo.com/net.html" title="WEB予約ページへ">気になる症状を相談する<span aria-hidden="true">→</span></a></div>
</div></section>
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
<!-- ==============================
  Reason / 選ばれる理由
============================== -->
<section class="top-reason" id="reasons"><div class="top-reason__inner">
<div class="top-reason__heading"><span class="top-reason__bg-en" aria-hidden="true">REASON</span><p class="top-reason__label">REASON</p><h2>三宮のアステオ歯科が<br><span class="top-reason__accent">選ばれる理由</span></h2></div>
<p class="top-reason__lead">神戸三宮アステオ歯科では、通いやすさだけでなく、治療のわかりやすさや選択肢の幅にも配慮しています。三宮で長く通える歯医者をお探しの方に、安心して治療を受けていただける環境づくりを大切にしています。</p>
<div class="top-reason__list"><article class="top-reason__item"><div class="top-reason__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/information02.webp" alt="JR三ノ宮駅周辺の駅前風景" loading="lazy"></div><div class="top-reason__body"><span class="top-reason__number">01</span><h3>JR三ノ宮駅徒歩30秒で通いやすい</h3><p>当院はJR三ノ宮駅から徒歩30秒の場所にあり、お仕事や学校、買い物の前後にも立ち寄りやすい立地です。平日は19時まで診療しているため、無理なく通院を続けやすい環境を整えています。</p></div></article><article class="top-reason__item"><div class="top-reason__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/end/end-flow01.jpg" alt="白衣姿の院長によるカウンセリング" loading="lazy"></div><div class="top-reason__body"><span class="top-reason__number">02</span><h3>院長がカウンセリングから治療まで<br class="asteo-both-break" aria-hidden="true">一貫して担当</h3><p>お口の状態や治療への希望をきちんと把握できるよう、院長がカウンセリングから診断、治療まで一貫して担当します。担当が途中で変わることによる伝達のずれを減らし、治療方針を共有しながら進めていきます。</p></div></article><article class="top-reason__item"><div class="top-reason__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/doctor02.webp" alt="白衣姿の院長によるマイクロスコープを用いた治療" loading="lazy"></div><div class="top-reason__body"><span class="top-reason__number">03</span><h3>保険診療から自由診療まで幅広く対応</h3><p>虫歯や歯周病などの保険診療に加え、精密根管治療、セラミック治療、インプラントなどの自由診療にも対応しています。一つの治療方法に絞るのではなく、お口の状態やご希望、費用面も踏まえながら選択肢をご説明します。</p></div></article><article class="top-reason__item"><div class="top-reason__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/explanation02.webp" alt="白衣姿の院長が画像を用いて治療方針を説明する様子" loading="lazy"></div><div class="top-reason__body"><span class="top-reason__number">04</span><h3>セカンドオピニオンのご相談にも対応</h3><p>「抜歯が必要と言われた」「ほかの治療方法も知ってから決めたい」といったご相談にも対応しています。これまでの診断や治療内容も確認しながら現在のお口の状態を診査し、考えられる治療方法をわかりやすくお伝えします。</p></div></article><article class="top-reason__item"><div class="top-reason__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/_sterile01.webp" alt="器具の滅菌・感染予防対策" loading="lazy"></div><div class="top-reason__body"><span class="top-reason__number">05</span><h3>徹底した滅菌・感染予防に配慮した<br class="asteo-both-break" aria-hidden="true">医院づくり</h3><p>治療に使用する器具は滅菌処理を行い、使い捨てにできるものはディスポーザブル製品を取り入れています。患者さまに落ち着いて治療を受けていただけるよう、診療室だけでなく院内全体の衛生管理にも取り組んでいます。</p></div></article></div></div></section>
<!-- ==============================
  Precision Support / 診断・治療の取り組み
============================== -->
<section class="top-gentle top-gentle--precision" id="precision-support"><div class="top-gentle__inner"><div class="top-gentle__heading"><h2>精密な診断・治療を<br class="asteo-sp-only-break" aria-hidden="true">支える当院の取り組み</h2><span class="top-gentle__heading-line"></span><p>神戸三宮アステオ歯科では、「今ある歯をできるだけ長く残す」ことを大切にしています。そのために、お口の中の細菌環境を整える、できるだけ歯を削らず神経を守る、根管内の感染を取り除き再発を防ぐことを目指すという「歯を残す3つの盾」の考え方を軸に、診断から治療後のケアまで取り組んでいます。</p></div><article class="top-gentle__card top-gentle__card--feature top-gentle__card--left"><div class="top-gentle__card-inner"><div class="top-gentle__title"><span>01</span><h3>CT・マイクロスコープを活用した<br class="asteo-sp-only-break" aria-hidden="true">精密な診断・治療</h3></div><div class="top-gentle__main"><div class="top-gentle__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/_microscope-ct.webp" alt="歯科用CTとマイクロスコープの設備写真" loading="lazy"></div><div class="top-gentle__text"><p>歯科用CTで歯や骨、根の状態を立体的に確認し、必要に応じてマイクロスコープで肉眼では見えにくい部分まで拡大して治療します。</p><p>特に根管治療では、細く複雑な根の内部を確認しながら処置することで、歯を残すための精密な治療につなげています。</p></div></div></div></article><article class="top-gentle__card top-gentle__card--feature top-gentle__card--right"><div class="top-gentle__card-inner"><div class="top-gentle__title"><span>02</span><h3>大阪歯科大学附属病院 歯科麻酔科で<br class="asteo-sp-only-break" aria-hidden="true">の勤務経験を<br class="asteo-pc-only-break" aria-hidden="true">活かした<br class="asteo-sp-only-break" aria-hidden="true">痛みに配慮した治療</h3></div><div class="top-gentle__main"><div class="top-gentle__photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/explanation01.webp" alt="白衣姿の院長による診療風景" loading="lazy"></div><div class="top-gentle__text"><p>院長は大阪歯科大学附属病院の歯科麻酔科で1年間勤務した経験があり、表面麻酔や電動麻酔器、細い注射針などを使い分けながら、治療時の負担を抑える工夫を行っています。</p><p>歯科治療への不安が強い方にも、治療内容を確認しながら進めていただけるよう配慮しています。</p></div></div></div></article><article class="top-gentle__card top-gentle__card--feature top-gentle__card--left"><div class="top-gentle__card-inner"><div class="top-gentle__title"><span>03</span><h3>Er:YAGレーザー・半導体レーザーを活用した虫歯・歯周病治療</h3></div><div class="top-gentle__main"><div class="top-gentle__photo"><img src="<?php echo get_template_directory_uri(); ?>/img/info/e18.jpg" alt="虫歯・歯周病治療で活用するレーザー機器" loading="lazy"></div><div class="top-gentle__text"><p>虫歯や歯周病への治療では、状態に応じてEr:YAGレーザーや半導体レーザーを活用しています。</p><p>当院が掲げる「3つの盾」の第一段階として、歯周病の原因となる細菌へのアプローチや、お口の中の環境を整えることから、再びトラブルを起こしにくい状態を目指します。</p><a class="top-gentle__inline-link" href="https://kobe-asteo.com/docs.html" title="虫歯治療について詳しく見るページへ">虫歯治療について詳しく見る<span aria-hidden="true">→</span></a></div></div></div></article><article class="top-gentle__card top-gentle__card--feature top-gentle__card--right"><div class="top-gentle__card-inner"><div class="top-gentle__title"><span>04</span><h3>歯を残すための治療から治療後の<br class="asteo-sp-only-break" aria-hidden="true">予防ケアまでサポート</h3></div><div class="top-gentle__main"><div class="top-gentle__photo"><img src="<?php $asteo_treatment_ext = 'png'; foreach (array('png', 'jpg', 'jpeg', 'webp') as $asteo_ext) { if (is_file(get_template_directory() . '/images/top/IMG_treament (1).' . $asteo_ext)) { $asteo_treatment_ext = $asteo_ext; break; } } echo esc_url(get_template_directory_uri() . '/images/top/' . rawurlencode('IMG_treament (1).' . $asteo_treatment_ext)); ?>" alt="歯を残すための治療から予防ケアまでの診療イメージ" loading="lazy"></div><div class="top-gentle__text"><p>虫歯が深くなった場合も、MTAセメントなどを用いてできるだけ歯や神経を残す治療を検討し、神経まで感染が及んでいる場合にはマイクロスコープを活用した根管治療へつなげます。</p><p>治療して終わりではなく、その後のメンテナンスまで含めて、天然の歯を長く使っていただくことを目指しています。</p><a class="top-gentle__inline-link" href="https://kobe-asteo.com/end/method.html" title="歯を残す3つの盾について詳しく見るページへ">歯を残す3つの盾を見る<span aria-hidden="true">→</span></a></div></div></div></article></div></section>
<!-- ==============================
  Private Treatment / 力を入れている自由診療
============================== -->
<section class="top-private" id="private-treatments"><div class="top-private__inner">
<div class="top-private__heading"><p class="top-private__kicker">PICK UP TREATMENT</p><h2>「歯を残したい・美しくしたい」<span class="top-private__keep">方へ｜</span><br>当院が力を入れている自由診療</h2><p class="top-private__subheading">専門性のある自由診療を、治療内容や素材の特徴とともにご紹介します。</p></div>
<div class="top-private__featured"><div class="top-private__featured-visual"><img src="<?php echo get_template_directory_uri(); ?>/images/top/20260605_ASTEO (50).jpg" alt="白衣姿の院長が実際に精密な歯科治療を行う様子" loading="lazy"><span class="top-private__photo-credit">ROOT CANAL TREATMENT</span></div><div class="top-private__featured-content"><p class="top-private__eyebrow">01 / ROOT CANAL</p><h3>【症例2,000件超】歯を残すことを目指す精密根管治療</h3><p>当院の根管治療では、歯科用CT、最大20倍まで拡大できるマイクロスコープ、ニッケルチタンファイル、根管形成を行うトライオート、高出力で殺菌を行うストリークレーザー、MTAなどの抗菌性セメントを症例に応じて使用します。肉眼では見えにくい根の内部まで確認し、他院で抜歯を勧められた歯についても、残せる可能性がないかを診査します。</p><div class="top-private__actions"><a href="https://kobe-asteo.com/end/" title="精密根管治療ページへ">精密根管治療について詳しく見る <span aria-hidden="true">→</span></a><a href="https://kobe-asteo.com/end/root-case.html" title="根管治療症例一覧ページへ">根管治療の症例を見る <span aria-hidden="true">→</span></a></div></div></div>
<div class="top-private__showcases" aria-label="特色ある自由診療のご案内">
  <article class="top-private__showcase top-private__showcase--ceramic">
    <div class="top-private__showcase-side" aria-hidden="true"><span>02 / AESTHETIC</span><span class="top-private__showcase-side-jp">美しい口元へ</span></div>
    <div class="top-private__showcase-visual"><span class="top-private__showcase-image-caption">CERAMIC RESTORATION</span><img src="<?php echo get_template_directory_uri(); ?>/img/lam/p5.jpg" alt="天然歯に近い色調を目指すセラミック補綴物" loading="lazy"></div>
    <div class="top-private__showcase-body">
      <p class="top-private__showcase-kicker">AESTHETIC DENTISTRY <span>02</span></p>
      <p class="top-private__showcase-overline">自然な色と形で、口元に調和を</p>
      <h3>天然歯との調和を目指す<br class="asteo-pc-only-break" aria-hidden="true"><br class="asteo-sp-only-break" aria-hidden="true">セラミック・審美治療</h3>
      <p class="top-private__showcase-description">詰め物・被せ物には、E-max、オールジルコニア、セレックによるセラミックなど複数の選択肢をご用意しています。前歯の透明感や色調を重視する場合、奥歯の強度を重視する場合など、治療する歯の位置や噛み合わせに合わせて素材を選択します。根管治療後の歯も、ファイバーコアからセラミック補綴まで一貫して対応しています。</p>
      <div class="top-private__showcase-features"><span>E-max</span><span>ジルコニア</span><span>セレック</span></div>
      <a class="top-private__showcase-link" href="https://kobe-asteo.com/nometal.html" title="セラミック・審美治療ページへ"><span>セラミック・審美治療について詳しく見る</span><span aria-hidden="true">→</span></a>
    </div>
  </article>
  <article class="top-private__showcase top-private__showcase--implant">
    <div class="top-private__showcase-side" aria-hidden="true"><span>03 / IMPLANT</span><span class="top-private__showcase-side-jp">メタルフリーの選択肢</span></div>
    <div class="top-private__showcase-visual"><span class="top-private__showcase-image-caption">ZIRCONIA IMPLANT</span><img src="<?php echo get_template_directory_uri(); ?>/img/zir/p1.jpg" alt="Z-Systemsの白いジルコニアインプラント" loading="lazy"></div>
    <div class="top-private__showcase-body">
      <p class="top-private__showcase-kicker">METAL FREE IMPLANT <span>03</span></p>
      <p class="top-private__showcase-overline">金属を使わない治療という選択</p>
      <h3>金属アレルギーに配慮した<br class="asteo-pc-only-break" aria-hidden="true"><br class="asteo-sp-only-break" aria-hidden="true">ジルコニアインプラント</h3>
      <p class="top-private__showcase-description">当院では、チタン製インプラントに加え、Z-Systems社の「Z-Look3」を用いたオールジルコニアインプラントにも対応しています。人工歯根だけでなくアバットメントもジルコニア製で、金属を使用しないインプラント治療を希望される方の選択肢となります。金属アレルギーが気になる方や、メタルフリー治療を希望される方に、お口の状態を確認したうえでご提案します。</p>
      <div class="top-private__showcase-features"><span>Z-Look3</span><span>オールジルコニア</span></div>
      <a class="top-private__showcase-link" href="https://kobe-asteo.com/zirconia.html" title="ジルコニアインプラントページへ"><span>ジルコニアインプラントについて詳しく見る</span><span aria-hidden="true">→</span></a>
    </div>
  </article>
</div></div></section>
<!-- ==============================
  Cases / 精密根管治療の症例
============================== -->
<section class="top-cases end-treatment-case" id="root-cases"><div class="end-treatment-case__inner"><div class="end-treatment-case__head"><p class="end-treatment-case__eyebrow">CASE STUDY</p><h2 class="end-treatment-case__title">当院の精密根管治療の<br class="asteo-sp-only-break" aria-hidden="true">症例紹介</h2><div class="end-treatment-case__line" aria-hidden="true"></div><p class="end-treatment-case__lead">症状や状態に合わせて、歯を残すための治療をご提案します。</p></div><div class="end-treatment-case__list"><article class="end-treatment-case__card"><div class="end-treatment-case__label"><span>CASE</span><span class="end-treatment-case__label-number">01</span></div>
<h3 class="end-treatment-case__card-title">奥歯がグラグラし、膿がたまっていた<br class="asteo-sp-only-break" aria-hidden="true">症例</h3>
<div class="end-treatment-case__photos"><div class="end-treatment-case__photo"><p>BEFORE</p><img src="<?php echo get_template_directory_uri(); ?>/images/end/asteocase01.png" alt="奥歯がグラグラし、膿がたまっていた症例の治療前レントゲン画像" loading="lazy"></div><div class="end-treatment-case__photo-arrow" aria-hidden="true"></div><div class="end-treatment-case__photo"><p class="is-after">AFTER</p><img src="<?php echo get_template_directory_uri(); ?>/images/end/asteocase02.png" alt="奥歯がグラグラし、膿がたまっていた症例の治療後レントゲン画像" loading="lazy"></div></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">主訴</div><p>右下の奥歯がグラグラする、膿がたまっている</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">治療内容</div><p>精密根管治療と骨再生因子を用いた治療を行い、フラップ手術などの外科処置を行わずに治療を進めました。</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">リスク・副作用</div><p>歯や根の状態によっては症状が改善しないことがあり、再治療や外科処置、抜歯が必要になる場合があります。</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">治療期間と治療費</div><p>来院回数：4回<br>治療費：121,000円～165,000円（税込）<br>※根管治療のみの費用。セラミック治療は含みません。</p></div>
<div class="end-treatment-case__case-link"><a href="https://kobe-asteo.com/end/" title="精密根管治療の症例を詳しく見る">この症例を詳しく見る <span aria-hidden="true">→</span></a></div>
</article><article class="end-treatment-case__card"><div class="end-treatment-case__label"><span>CASE</span><span class="end-treatment-case__label-number">02</span></div>
<h3 class="end-treatment-case__card-title">他院で奥歯6本の抜歯を勧められた症例</h3>
<div class="end-treatment-case__photos"><div class="end-treatment-case__photo"><p>BEFORE</p><img src="<?php echo get_template_directory_uri(); ?>/images/end/asteocase03.png" alt="他院で奥歯6本の抜歯を勧められた症例の治療前レントゲン画像" loading="lazy"></div><div class="end-treatment-case__photo-arrow" aria-hidden="true"></div><div class="end-treatment-case__photo"><p class="is-after">AFTER</p><img src="<?php echo get_template_directory_uri(); ?>/images/end/asteocase04.png" alt="他院で奥歯6本の抜歯を勧められた症例の治療後レントゲン画像" loading="lazy"></div></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">主訴</div><p>膿による強い腫れがあり、他院で奥歯6本の抜歯を勧められた</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">治療内容</div><p>当院で根管治療を行い、経過を確認しながらセラミックによる補綴治療で歯の形態を修復しました。</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">リスク・副作用</div><p>感染の程度や歯根の状態によっては、根管治療だけでは歯を残せず、外科処置や抜歯が必要になる場合があります。</p></div>
<div class="end-treatment-case__result"><div class="end-treatment-case__result-label">治療期間と治療費</div><p>治療期間：約1か月（骨の状態が回復するまでの経過観察は約半年～）<br>治療費：99,000円～132,000円（税込）／1本<br>※根管治療のみの費用。セラミック治療は含みません。</p></div>
<div class="end-treatment-case__case-link"><a href="https://kobe-asteo.com/end/" title="精密根管治療の症例を詳しく見る">他院で抜歯と言われた方の<br class="asteo-sp-only-break" aria-hidden="true">症例を詳しく見る <span aria-hidden="true">→</span></a></div>
</article></div></div></section>
<!-- ==============================
  First Visit / 初めての方へ
============================== -->
<section class="top-firstvisit" id="firstvisit">
<div class="top-firstvisit__inner">
<div class="top-firstvisit__heading"><span aria-hidden="true" class="top-firstvisit__bg-en">FIRST VISIT</span><p class="top-firstvisit__label">FIRST VISIT</p><h2>初めての方へ</h2><span class="top-firstvisit__diamond"></span><p class="top-firstvisit__lead">初めての方にも安心してご来院いただけるよう、受診から治療後までの流れをご案内します。</p></div>
<div class="top-firstvisit__steps">
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>01</div><div class="top-firstvisit__icon"><i class="fa-solid fa-calendar-days"></i></div><div class="top-firstvisit__body"><h3>ご予約・受付</h3><p>お電話または24時間WEB予約でご予約ください。ご来院後、受付にてご案内します。</p></div></div>
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>02</div><div class="top-firstvisit__icon"><i class="fa-solid fa-comments"></i></div><div class="top-firstvisit__body"><h3>問診・カウンセリング</h3><p>お悩みやご希望、これまでの治療経過などを詳しくお伺いします。</p></div></div>
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>03</div><div class="top-firstvisit__icon"><i class="fa-solid fa-tooth"></i></div><div class="top-firstvisit__body"><h3>検査・診断</h3><p>レントゲン撮影やお口の中の検査を行い、現在の状態を把握します。</p></div></div>
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>04</div><div class="top-firstvisit__icon"><i class="fa-solid fa-clipboard"></i></div><div class="top-firstvisit__body"><h3>治療計画のご提案</h3><p>検査結果をもとに、治療方法や期間、費用についてご説明します。</p></div></div>
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>05</div><div class="top-firstvisit__icon"><i class="fa-solid fa-stethoscope"></i></div><div class="top-firstvisit__body"><h3>治療</h3><p>治療内容をご確認いただき、ご納得いただいたうえで治療を進めます。</p></div></div>
<div class="top-firstvisit__step"><span class="top-firstvisit__timeline-diamond"></span><div class="top-firstvisit__number"><small>STEP</small>06</div><div class="top-firstvisit__icon"><i class="fa-solid fa-shield-heart"></i></div><div class="top-firstvisit__body"><h3>メンテナンス・予防</h3><p>治療後は定期的なメンテナンスで、健康なお口の状態を維持していきます。</p></div></div>
</div>
<div class="top-firstvisit__message">
                <span class="top-firstvisit__message-diamond"></span>

                <p>
                    ご不明な点がございましたら、<br class="sp_only">お気軽にスタッフまでお声がけください。
                </p>
            </div>
</div>
</section>
<!-- ==============================
  Fee / 治療費・お支払い
============================== -->
<section class="top-fee" id="fee"><div class="top-fee__inner"><div class="top-fee__heading"><p class="top-fee__label">PRICE &amp; PAYMENT</p><h2>治療費・お支払いに<br class="asteo-sp-only-break" aria-hidden="true">ついて</h2><span class="top-fee__ornament" aria-hidden="true"></span><p class="top-fee__intro">神戸三宮アステオ歯科では、保険診療から精密根管治療・セラミック治療などの自由診療まで、治療内容と費用を事前にご説明しています。治療方法だけでなく費用についても確認いただき、納得したうえで治療を進められるよう心がけています。</p></div>
<div class="top-fee__panels"><article class="top-fee__panel"><p class="top-fee__index">01 <span>INSURANCE</span></p><h3>保険診療の費用について</h3><p>虫歯や歯周病など、保険が適用される治療にも対応しています。窓口でのお支払い額は保険の負担割合や検査・治療内容によって変わるため、必要な処置をご説明しながら進めていきます。</p><a href="https://kobe-asteo.com/price.html" title="料金案内ページへ">保険診療の料金を詳しく見る <span aria-hidden="true">→</span></a></article>
<article class="top-fee__panel top-fee__panel--private"><p class="top-fee__index">02 <span>PRIVATE TREATMENT</span></p><h3>自由診療の料金について</h3><p>精密根管治療やセラミック治療、インプラントなどの自由診療は、歯の状態や治療方法によって費用が異なります。精密根管治療では、診査後に必要な治療回数や内容、費用の目安をご案内しています。詳しい料金は料金ページでご確認いただけます。</p><div class="top-fee__panel-links"><a href="https://kobe-asteo.com/price.html" title="自由診療の料金案内ページへ">自由診療の料金を詳しく見る <span aria-hidden="true">→</span></a><a href="https://kobe-asteo.com/end/root-price.html" title="精密根管治療の費用ページへ">精密根管治療の費用を詳しく見る <span aria-hidden="true">→</span></a></div></article></div>
<div class="top-fee__payment"><div class="top-fee__payment-title"><p class="top-fee__index">03 <span>PAYMENT</span></p><h3>お支払い方法</h3></div><div class="top-fee__payment-body"><p>現金のほか、各種クレジットカードでのお支払いに対応しています。自由診療では、治療内容に応じてデンタルローンもご利用いただけます。医療費控除の対象となる治療もありますので、費用やお支払い方法について気になることがあれば、治療を始める前にご確認ください。</p><ul class="top-fee__methods"><li>現金</li><li>各種クレジットカード</li><li>デンタルローン</li><li>医療費控除</li></ul></div></div>
<div class="top-fee__cta"><a href="https://kobe-asteo.com/price.html" title="料金・お支払い方法のご案内ページへ">料金・お支払い方法を詳しく見る <span aria-hidden="true">→</span></a></div></div></section>
<!-- ==============================
  Interior / 院内のご案内
============================== -->
<section class="top-interior" id="interior"><div class="top-interior__inner"><div class="top-interior__heading"><span class="top-interior__bg-en" aria-hidden="true">INTERIOR</span><p class="top-interior__label">INTERIOR</p><h2>院内のご案内</h2><span class="top-interior__diamond" aria-hidden="true"></span><p class="top-interior__lead">歯科医院らしくない、静かな時間の流れる空間を目指しました。<br>受付からお帰りまで、ゆったりとお過ごしいただけます。</p></div>
<div class="top-interior__main"><div class="top-interior__main-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior05.webp" alt="マイクロスコープを備えたプライバシーに配慮した特別診療室" loading="lazy"></div><div class="top-interior__main-text"><span class="top-interior__num">01</span><h3>プライバシーに配慮した<br class="asteo-pc-only-break" aria-hidden="true">半個室<br class="asteo-sp-only-break" aria-hidden="true">診療室・特別診療室</h3><p>診療室は周囲からの視線に配慮した半個室となっており、お口のお悩みや治療について落ち着いてお話しいただけます。より精密な治療を行う際には特別診療室も使用し、治療内容に合わせた環境で診療を進めています。</p></div></div>
<div class="top-interior__main top-interior__main--reverse"><div class="top-interior__main-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior06.webp" alt="ベビーカー・車いすでも移動しやすいバリアフリー設計の診療エリア" loading="lazy"></div><div class="top-interior__main-text"><span class="top-interior__num">02</span><h3>ベビーカーや車いすでも<br class="asteo-pc-only-break" aria-hidden="true">通いやすいバリアフリー設計</h3><p>院内は段差を抑えたバリアフリー設計で、ベビーカーをご利用の方や車いすの方にも移動しやすい環境です。年齢や生活スタイルを問わず、三宮で継続して通いやすい歯科医院を目指しています。</p></div></div>
<div class="top-interior__grid top-interior__grid--gallery"><article class="top-interior__card"><div class="top-interior__card-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior01.webp" alt="待合" loading="lazy"></div><div class="top-interior__card-body"><p class="top-interior__caption-heading">待合</p><p>落ち着いた待合スペースをご用意しています。</p></div></article><article class="top-interior__card"><div class="top-interior__card-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior02.webp" alt="受付" loading="lazy"></div><div class="top-interior__card-body"><p class="top-interior__caption-heading">受付</p><p>明るく清潔な受付でお迎えします。</p></div></article><article class="top-interior__card"><div class="top-interior__card-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior03.webp" alt="カウンセリングルーム" loading="lazy"></div><div class="top-interior__card-body"><p class="top-interior__caption-heading">カウンセリングルーム</p><p>画像を用いて治療内容をわかりやすくご説明します。</p></div></article><article class="top-interior__card"><div class="top-interior__card-photo"><img src="<?php echo get_template_directory_uri(); ?>/images/top/top-interior04.webp" alt="半個室診療室" loading="lazy"></div><div class="top-interior__card-body"><p class="top-interior__caption-heading">半個室診療室</p><p>プライバシーに配慮した治療空間です。</p></div></article></div><div class="top-interior__message"><p>お口のお悩みを安心してご相談いただけるよう、<br class="asteo-sp-only-break" aria-hidden="true">院内環境を整えています。</p></div></div></section>
<!-- ==============================
  Equipment / 設備紹介
============================== -->
<section class="top-equipment" id="equipment">
<div class="top-equipment__inner">
<div class="top-equipment__heading"><span aria-hidden="true" class="top-equipment__bg-en">EQUIPMENT</span><p class="top-equipment__label">EQUIPMENT</p><h2>設備紹介</h2></div>
<div class="top-equipment__list">
<article class="top-equipment__item"><div class="top-equipment__photo"><img alt="マイクロスコープ" src="<?php echo get_template_directory_uri(); ?>/images/top/microscope.webp"/></div><div class="top-equipment__body"><p class="top-equipment__caption-heading">マイクロスコープ</p><p>患部を拡大して確認し、より精密な根管治療につなげます。</p></div></article>
<article class="top-equipment__item"><div class="top-equipment__photo"><img alt="歯科用CT" src="<?php echo get_template_directory_uri(); ?>/images/top/ct.webp"/></div><div class="top-equipment__body"><p class="top-equipment__caption-heading">歯科用CT</p><p>立体的な画像で骨や歯の状態を把握し、より的確な診断・診療に役立てます。</p></div></article>
<article class="top-equipment__item"><div class="top-equipment__photo"><img alt="滅菌器 オートクレーブ" src="<?php echo get_template_directory_uri(); ?>/images/top/_sterile01.webp"/></div><div class="top-equipment__body"><p class="top-equipment__caption-heading">滅菌器（オートクレーブ）</p><p>治療器具を高圧蒸気で滅菌し、院内感染予防に努めています。</p></div></article>
<article class="top-equipment__item"><div class="top-equipment__photo"><img alt="拡大鏡ルーペ" src="<?php echo get_template_directory_uri(); ?>/images/top/loupe.webp"/></div><div class="top-equipment__body"><p class="top-equipment__caption-heading">拡大鏡ルーペ</p><p>視野を拡大し、細かな部分まで丁寧に確認しながら治療を行います。</p></div></article>
<article class="top-equipment__item"><div class="top-equipment__photo"><img alt="口腔内スキャナー" src="<?php echo get_template_directory_uri(); ?>/images/top/scan.webp"/></div><div class="top-equipment__body"><p class="top-equipment__caption-heading">口腔内スキャナー</p><p>お口の中をスキャンし、わかりやすい説明と精密な治療計画に活用します。</p></div></article>
</div>
</div>
</section>
<!-- ==============================
  Menu / 診療メニュー
============================== -->
<section class="top-menu">
<div class="top-menu__inner">
<!-- 見出し -->
<div class="top-menu__heading">
<span aria-hidden="true" class="top-menu__bg-en">
                    MENU
                </span>
<p class="top-menu__label">
                    MENU
                </p>
<h2>
                    診療メニュー
                </h2>
<p class="top-menu__lead">
                    当院では、虫歯・歯周病などの一般歯科から、根管治療・予防・審美歯科まで、<br/>
                    幅広い診療に対応しています。<br class="sp_only"/>
<span>気になる症状に合わせてご相談ください。</span>
</p>
</div>
<!-- ==============================
      01 歯を守る治療
    ============================== -->
<div class="top-menu__box">
<div class="top-menu__box-heading">
<div class="top-menu__icon">
<img alt="" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/top/icon-protect-2.webp"/>
</div>
<div class="top-menu__box-title">
<p class="top-menu__category-heading">歯を守る治療</p>
<p>
                            できるだけ歯を残すための治療。
                        </p>
</div>
</div>
<div class="top-menu__links top-menu__links--2col top-menu__links--protect">
<div>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/docs.html" title="虫歯の診療案内を見る">虫歯</a></h3>
<a href="https://kobe-asteo.com/laser-html.html">
                            プラズマレーザー治療
                        </a>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/end/" title="根管治療の診療案内を見る">根管治療</a></h3>
</div>
<div>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/perio.html" title="歯周病の診療案内を見る">歯周病</a></h3>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/prevention.html" title="予防歯科の診療案内を見る">予防歯科</a></h3>
</div>
</div>
</div>
<!-- ==============================
      02 見た目・機能の回復
    ============================== -->
<div class="top-menu__box">
<div class="top-menu__box-heading">
<div class="top-menu__icon">
<img alt="" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/top/icon-recovery-2.webp"/>
</div>
<div class="top-menu__box-title">
<p class="top-menu__category-heading">見た目・機能の回復</p>
<p>
                            矯正・インプラント・審美など、<br class="sp_only"/>見た目と噛みやすさに配慮した治療。
                        </p>
</div>
</div>
<div class="top-menu__links top-menu__links--3col top-menu__links--recovery">
<div>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/geka.html" title="親知らず・口腔外科の診療案内を見る">親知らず・口腔外科</a></h3>
<a href="https://kobe-asteo.com/miracle.html">ミラクルデンチャー</a>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/gishi.html" title="入れ歯の診療案内を見る">入れ歯</a></h3>
<a href="https://kobe-asteo.com/child.html">小児歯列矯正</a>
</div>
<div>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/implant.html" title="インプラントの診療案内を見る">インプラント</a></h3>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/mouth.html" title="矯正歯科の診療案内を見る">矯正歯科</a></h3>
<a href="https://kobe-asteo.com/laminate.html">ラミネートベニア</a>
</div>
<div>
<a href="https://kobe-asteo.com/direct.html">ダイレクトボンディング</a>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/nometal.html" title="セラミックの診療案内を見る">セラミック</a></h3>
<a href="https://kobe-asteo.com/all.html">All on 4・6</a>
<a href="https://kobe-asteo.com/zirconia.html">ジルコニアインプラント</a>
</div>
</div>
</div>
<!-- ==============================
      03 その他の専門治療
    ============================== -->
<div class="top-menu__box">
<div class="top-menu__box-heading">
<div class="top-menu__icon">
<img alt="" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/top/icon-specialty-2.webp"/>
</div>
<div class="top-menu__box-title">
<p class="top-menu__category-heading">その他の専門治療</p>
<p>
                            幅広いお悩みにワンストップで対応。
                        </p>
</div>
</div>
<div class="top-menu__links top-menu__links--2col top-menu__links--specialty">
<div>
<h3 class="top-menu__service-title"><a href="https://kobe-asteo.com/white.html" title="ホワイトニングの診療案内を見る">ホワイトニング</a></h3>
<a href="https://kobe-asteo.com/jaw.html">顎関節症・歯ぎしり etc</a>
</div>
<div>
<a href="https://kobe-asteo.com/amalgam.html">アマルガム除去</a>
<a href="https://kobe-asteo.com/invisible.html">見えない矯正</a>
</div>
</div>
</div>
<!-- 注釈 -->
<p class="top-menu__note">
                ※根管治療など一部の専門治療は自費診療となる場合があります。
                詳しくは各ページをご確認ください。
            </p>
</div>
</section>
<!-- ==============================
  FAQ / よくあるご質問
============================== -->
<section class="top-faq" id="faq">
<div class="top-faq__inner">
<div class="top-faq__heading"><span aria-hidden="true" class="top-faq__bg-en">FAQ</span><p class="top-faq__label">FAQ</p><h2>よくあるご質問</h2><div class="top-faq__heading-decoration"></div></div>
<p class="top-faq__lead">
                    患者さまから多くいただくご質問をまとめました。<br>
                    ご不明な点がございましたらお気軽にお問い合わせください。
                </p>
<div class="top-faq__list">
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">初診ではどのような検査や診察を<br class="asteo-sp-only-break" aria-hidden="true">行いますか？</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>お悩みやご希望を伺ったうえで、お口の状態に応じてレントゲン撮影や口腔内の検査などを行い、現在の状態と治療の選択肢をご説明します。</p></div></details>
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">保険診療にも対応していますか？</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>はい。虫歯や歯周病などの保険診療に対応しています。治療内容によって自由診療をご案内する場合は、事前に選択肢と費用をご説明します。</p></div></details>
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">自由診療の費用や支払い方法を<br class="asteo-sp-only-break" aria-hidden="true">教えてください</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>自由診療の費用は治療方法や使用する材料によって異なります。詳しくは料金ページをご確認いただき、診査後にも個別にご説明します。</p></div></details>
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">痛みに不安がありますが<br class="asteo-sp-only-break" aria-hidden="true">相談できますか？</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>はい。表面麻酔や電動麻酔器、細い注射針などを使い分け、治療時の負担を抑えるよう配慮しています。</p></div></details>
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">セカンドオピニオンだけでも<br class="asteo-sp-only-break" aria-hidden="true">相談できますか？</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>はい。他院で抜歯を勧められた場合なども、現在のお口の状態を診査し、考えられる治療方法をご説明します。</p></div></details>
<details class="top-faq__item"><summary class="top-faq__question"><span class="top-faq__q">Q</span><h3 class="top-faq__question-text">JR三ノ宮駅からどのように行けば<br class="asteo-sp-only-break" aria-hidden="true">よいですか？</h3><span class="top-faq__arrow"></span></summary><div class="top-faq__answer"><span class="top-faq__a">A</span><p>JR三ノ宮駅西口から徒歩30秒です。各線三宮駅からもアクセスしやすい立地です。</p></div></details>
</div>
</div>
</section>
<!-- ==============================
  Contact / まとめ
============================== -->
<section class="top-contact">
<!-- 背景画像 -->
<div class="top-contact__bg top-contact__bg--left"></div>
<div class="top-contact__bg top-contact__bg--right"></div>
<div class="top-contact__inner">
<!-- 背景英字 -->
<span aria-hidden="true" class="top-contact__bg-en">
                CONTACT
            </span>
<!-- 小見出し -->
<p class="top-contact__label">
                CONTACT
            </p>
<!-- メイン見出し -->
<h2 class="top-contact__title">三宮で歯医者をお探しなら、<br/><span>神戸三宮アステオ歯科へ</span></h2>
<!-- キャッチ -->
<div class="top-contact__catch">
<p>
                    できるだけ削らず、できるだけ抜かず、<br>
                    あなたの歯を守る治療を。
                <br></p>
</div>
<!-- 説明 -->
<div class="top-contact__text">
<p>
                    三宮で歯医者をお探しなら、<br class="sp_only">まずはお気軽にご相談・ご予約ください。
                <br></p>
<p class="top-contact__access">
<i aria-hidden="true" class="fa-solid fa-location-dot"></i>
                    JR三ノ宮駅西口徒歩30秒・土曜診療
                </p>
</div>
<!-- CTA -->
<div class="top-contact__buttons">
<a class="top-contact__btn top-contact__btn--web" href="https://kobe-asteo.com/net.html">
<i aria-hidden="true" class="fa-solid fa-calendar-days"></i>
<span>24時間WEB予約</span>
</a>
<a class="top-contact__btn top-contact__btn--tel" href="tel:0783324182">
<i aria-hidden="true" class="fa-solid fa-phone"></i>
<span>電話 078-332-4182</span>
</a>
</div>
</div>
</section>
<!-- ==============================
  Access / アクセス・診療時間
============================== -->
<section class="top-access">
<span aria-hidden="true" class="top-access__bg-survey">
            SURVEY
        </span>
<div class="top-access__inner">
<!-- 見出し -->
<div class="top-access__heading">
<span aria-hidden="true" class="top-access__bg-access">
                    ACCESS
                </span>
<p class="top-access__label">
                    ACCESS
                </p>
<h2>
                    アクセス・診療時間
                </h2><h3 class="top-access__station-heading">JR三ノ宮駅から徒歩30秒</h3>
<span class="top-access__heading-line"></span>
</div>
<!-- コンテンツ -->
<div class="top-access__content">
<!-- Google Map -->
<div class="top-access__map">
<iframe allowfullscreen="" height="450" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3280.491232722581!2d135.1892423810726!3d34.69278791383847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60008f6940cc1885%3A0x62277d9790d55a85!2z5Yy755mC5rOV5Lq656S-5Zuj5piO5pif5LyaIOelnuaIuOS4ieWuruOCouOCueODhuOCquatr-enkQ!5e0!3m2!1sja!2sjp!4v1786594940747!5m2!1sja!2sjp" style="border:0;" title="神戸三宮アステオ歯科 アクセスマップ" width="600"></iframe>
</div>
<!-- 右側 -->
<div class="top-access__info">
<!-- 診療時間 -->
<div class="top-access__schedule">
<h3>診療時間</h3>
<div class="top-access__table-wrap">
<table>
<thead>
<tr>
<th></th>
<th>月</th>
<th>火</th>
<th>水</th>
<th>木</th>
<th>金</th>
<th>土</th>
<th>日</th>
</tr>
</thead>
<tbody>
<tr>
<th>10:00-13:30</th>
<td>◎</td>
<td>●</td>
<td>●</td>
<td>−</td>
<td>●</td>
<td>★</td>
<td>−</td>
</tr>
<tr>
<th>15:00-19:00</th>
<td>◎</td>
<td>●</td>
<td>●</td>
<td>−</td>
<td>●</td>
<td>★</td>
<td>−</td>
</tr>
</tbody>
</table>
</div>
<p class="top-access__note">
                            ◎ 月曜日 10:00-15:00 / 17:00-19:00　★ 土曜日 9:00-12:30 / 14:00-18:00<br/>
                            平日は19:00まで診療（最終受付 18:30）<br/>
                            祝日のある週は木曜日も診療します
                        </p>
<p class="top-access__holiday">
                            休診日：木曜・日曜・祝日
                        </p>
</div>
<!-- 住所 -->
<p class="top-access__address">
<i aria-hidden="true" class="fa-solid fa-location-dot"></i>
<span>
                            〒650-0021 兵庫県神戸市中央区三宮町1-7-19 北星ビル5F
                        </span>
</p>
<!-- TEL・WEB -->
<div class="top-access__buttons">
<a class="top-access__tel" href="tel:0783324182">
<span>
<i aria-hidden="true" class="fa-solid fa-phone"></i>
                                TEL
                            </span>

                                078-332-4182
                            
</a>
<a class="top-access__web" href="https://kobe-asteo.com/net.html">
                            24時間WEB予約
                        </a>
</div>
<p class="top-access__station">
                        JR三ノ宮駅西口すぐ
                    </p>
</div>
</div>
</div>
</section>
<!-- ==============================
  Calendar / News / 診療カレンダー・お知らせ
============================== -->
<section class="asteo-info-section" id="information">
<div class="asteo-info-section__inner">
<!-- 見出し -->
<div class="asteo-info-section__heading">
<span aria-hidden="true" class="asteo-info-section__bg-en">
                    CALENDAR / NEWS
                </span>
<span class="asteo-info-section__en">
                    CALENDAR / NEWS
                </span>
<h2 class="asteo-info-section__title">
                    診療カレンダー・お知らせ
                </h2>
<div class="asteo-info-section__decoration">
<span></span>
</div>
</div>
<div class="asteo-info-section__grid">
<!-- ==============================
        診療カレンダー
      ============================== -->
<div class="asteo-info-panel asteo-info-panel--calendar">
<div class="asteo-info-panel__heading">
<span aria-hidden="true" class="asteo-info-panel__icon">
<svg viewbox="0 0 24 24">
<path d="M7 2v3M17 2v3M3.5 9h17M5.5 4h13a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"></path>
<path d="M7.5 13h2M11 13h2M14.5 13h2M7.5 17h2M11 17h2M14.5 17h2"></path>
</svg>
</span>
<h3 class="asteo-info-panel__title">
                            診療カレンダー
                        </h3>
</div>
<div class="asteo-info-panel__calendar-wrap">
<div id="calen">
<?php
            echo do_shortcode(
              '[xo_event_calendar id="test01" holidays="all" previous="0" next="0" months="2"]'
            );
            ?>
</div>
<div class="asteo-info-calendar__legend">
<span></span>
                            休診日
                        </div>
</div>
</div>
<!-- ==============================
        お知らせ
      ============================== -->
<div class="asteo-info-panel asteo-info-panel--news">
<div class="asteo-info-panel__heading">
<span aria-hidden="true" class="asteo-info-panel__icon">
<svg viewbox="0 0 24 24">
<path d="M4 11v3a2 2 0 0 0 2 2h2l2 4h3l-2-4h1l7 3V6l-7 3H6a2 2 0 0 0-2 2Z"></path>
<path d="M19 10a3 3 0 0 1 0 5"></path>
</svg>
</span>
<h3 class="asteo-info-panel__title">
                            お知らせ
                        </h3>
</div>
<?php
        $asteo_news_query = new WP_Query(
          array(
            'post_type'           => 'news',
            'post_status'         => 'publish',
            'posts_per_page'      => 5,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
          )
        );
        ?>


                    <div class="asteo-info-news">
<?php if ( $asteo_news_query->have_posts() ) : ?>

                        <ul class="asteo-info-news__list">
<?php
              while ( $asteo_news_query->have_posts() ) :
                $asteo_news_query->the_post();
              ?>

                            <li class="asteo-info-news__item">
<a class="asteo-info-news__link" href="<?php the_permalink(); ?>">
<span class="asteo-info-news__meta">
<time class="asteo-info-news__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
<?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?>
</time>
<span class="asteo-info-news__label">
                                            お知らせ
                                        </span>
</span>
<span class="asteo-info-news__title">
<?php the_title(); ?>
</span>
<span aria-hidden="true" class="asteo-info-news__arrow">
                                        ›
                                    </span>
</a>
</li>
<?php endwhile; ?>
</ul>
<?php else : ?>
<div class="asteo-info-news__empty">
<p>
                                現在、お知らせはありません。
                            </p>
</div>
<?php endif; ?>
<?php wp_reset_postdata(); ?>
</div>
<div class="asteo-info-panel__button-wrap">
<a class="asteo-info-panel__button" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">
                            お知らせ一覧を見る
                        </a>
</div>
</div>
</div>
</div>
</section>
<!-- ==============================
  フッター
============================== -->
    <nav class="asteo-sp-fixed-cta" aria-label="スマートフォン用予約メニュー">
        <a
            href="tel:0783324182"
            class="asteo-sp-fixed-cta__item asteo-sp-fixed-cta__item--tel"
            title="神戸三宮アステオ歯科へ電話する"
            data-cta-location="fixed-bottom"
            data-cta-type="tel"
        >
            <i class="fa-solid fa-phone" aria-hidden="true"></i>
            <span>電話する</span>
        </a>
        <a
            href="https://kobe-asteo.com/net.html"
            class="asteo-sp-fixed-cta__item asteo-sp-fixed-cta__item--web"
            title="24時間WEB予約ページへ"
            data-cta-location="fixed-bottom"
            data-cta-type="web-reserve"
        >
            <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
            <span>WEB予約</span>
        </a>
    </nav>
<footer class="asteo-footer">
        <div class="asteo-footer__inner">

            <div class="asteo-footer__info">
                <a href="/" class="asteo-footer__logo">
                    <img src="https://kobe-asteo.com/wp-content/themes/kobe-asteo/images/logo.png" alt="神戸三宮アステオ歯科">
                </a>

                <div class="asteo-footer__address">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <p>
                        〒650-0021<br>
                        兵庫県神戸市中央区三宮町1-7-19<br>
                        北星ビル5F
                    </p>
                </div>

                <a href="tel:0783324182" class="asteo-footer__tel">
                    <i class="fa-solid fa-phone" aria-hidden="true"></i>
                    <span>078-332-4182</span>
                </a>

                <div class="asteo-footer__time">
                    <div class="asteo-footer__time-title">
                        <i class="fa-solid fa-clock" aria-hidden="true"></i>
                        <span>診療時間</span>
                    </div>
                    <div class="asteo-footer__time-box">
                        <p>月 10:00-15:00 / 17:00-19:00</p>
                        <p>火・水・金 10:00-13:30 / 15:00-19:00</p>
                        <p>土 9:00-12:30 / 14:00-18:00</p>
                        <p>平日の最終受付 18:30</p>
                        <p>休診日：木曜・日曜・祝日</p>
                        <p>祝日のある週は木曜日も診療します</p>
                    </div>
                </div>
            </div>

            <nav class="asteo-footer__sitemap" aria-label="フッターサイトマップ">
                <h2 class="asteo-footer__heading">SITEMAP</h2>

                <ul class="asteo-footer__nav">

                    <li class="asteo-footer__nav-item has-footer-submenu">
                        <a href="https://kobe-asteo.com/info.html" class="asteo-footer__nav-link">クリニック紹介</a>
                        <button class="asteo-footer__submenu-btn" type="button" aria-label="クリニック紹介のメニューを開く"></button>

                        <ul class="asteo-footer__submenu">
                            <li><a href="https://kobe-asteo.com/info.html">クリニック紹介</a></li>
                            <li><a href="https://kobe-asteo.com/policy.html">医院理念</a></li>
                            <li><a href="https://kobe-asteo.com/staff.html">院長紹介</a></li>
                            <li><a href="https://kobe-asteo.com/mekkin.html">滅菌対策</a></li>
                            <li><a href="https://kobe-asteo.com/first.html">初めて受診されるお子様の保護者様へ</a></li>
                            <li><a href="https://kobe-asteo.com/rec.html">求人情報</a></li>
                        </ul>
                    </li>

                    <li class="asteo-footer__nav-item has-footer-submenu">
                        <a href="https://kobe-asteo.com/list.html" class="asteo-footer__nav-link">診療メニュー</a>
                        <button class="asteo-footer__submenu-btn" type="button" aria-label="診療メニューを開く"></button>

                        <ul class="asteo-footer__submenu">
                            <li><a href="https://kobe-asteo.com/prevention.html">予防歯科</a></li>
                            <li><a href="https://kobe-asteo.com/gishi.html">入れ歯（義歯）</a></li>
                            <li><a href="https://kobe-asteo.com/mouth.html">マウスピース矯正</a></li>
                            <li><a href="https://kobe-asteo.com/child.html">小児歯列矯正</a></li>
                            <li><a href="https://kobe-asteo.com/nometal.html">セラミック治療</a></li>
                            <li><a href="https://kobe-asteo.com/white.html">ホワイトニング</a></li>
                            <li><a href="https://kobe-asteo.com/implant.html">インプラント</a></li>
                            <li><a href="https://kobe-asteo.com/geka.html">口腔外科</a></li>
                            <li><a href="https://kobe-asteo.com/jaw.html">顎関節症・歯ぎしり</a></li>
                        </ul>
                    </li>

                    <li class="asteo-footer__nav-item has-footer-submenu">
                        <a href="https://kobe-asteo.com/end/" class="asteo-footer__nav-link">根管治療</a>
                        <button class="asteo-footer__submenu-btn" type="button" aria-label="根管治療のメニューを開く"></button>

                        <ul class="asteo-footer__submenu">
                            <li><a href="https://kobe-asteo.com/end/">根管治療</a></li>
                            <li><a href="https://kobe-asteo.com/end/root.html">根管治療とは</a></li>
                            <li><a href="https://kobe-asteo.com/end/root-flow.html">根管治療の流れとは</a></li>
                            <li><a href="https://kobe-asteo.com/end/equipment.html">根管治療で使用する器具・設備</a></li>
                            <li><a href="https://kobe-asteo.com/end/root-price.html">根管治療の費用について</a></li>
                            <li><a href="https://kobe-asteo.com/end/root-case.html">根管治療症例一覧</a></li>
                            <li><a href="https://kobe-asteo.com/end/pulp.html">神経を残す治療</a></li>
                            <li><a href="https://kobe-asteo.com/end/referral.html">医療機関の方へ</a></li>
                            <li><a href="https://kobe-asteo.com/end/method.html">歯を残す考え方（3つの盾）</a></li>
                        </ul>
                    </li>

                    <li class="asteo-footer__nav-item has-footer-submenu">
                        <a href="https://kobe-asteo.com/access.html" class="asteo-footer__nav-link">ご予約・アクセス</a>
                        <button class="asteo-footer__submenu-btn" type="button" aria-label="ご予約・アクセスのメニューを開く"></button>

                        <ul class="asteo-footer__submenu">
                            <li><a href="https://kobe-asteo.com/price.html">料金表</a></li>
                            <li><a href="https://kobe-asteo.com/access.html">アクセス</a></li>
                            <li><a href="https://kobe-asteo.com/net.html">24時間WEB予約</a></li>
                        </ul>
                    </li>

                </ul>
            </nav>

            <div class="asteo-footer__right">
                <div class="asteo-footer__reserve">
                    <h2 class="asteo-footer__heading">WEB RESERVATION</h2>

                    <a href="https://kobe-asteo.com/net.html" class="asteo-footer__reserve-btn">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        <span>24時間WEB予約</span>
                        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="asteo-footer__sns">
                    <h2 class="asteo-footer__heading">FOLLOW US</h2>

                    <ul class="asteo-footer__sns-list">
                        <li>
                            <a href="https://www.instagram.com/asuteo4182/" aria-label="Instagram">
                                <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/nadastdc/" aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                            </a>
                        </li>
                        <!--             <li>
              <a href="#" aria-label="LINE">
                <i class="fa-brands fa-line" aria-hidden="true"></i>
              </a>
            </li>
            <li>
              <a href="#" aria-label="YouTube">
                <i class="fa-brands fa-youtube" aria-hidden="true"></i>
              </a>
            </li> -->
                    </ul>
                </div>
            </div>

        </div>

        <div class="asteo-footer__copy">
            <p>© KOBE SANNOMIYA ASTEO DENTAL OFFICE. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="<?php echo get_template_directory_uri(); ?>/js/top-test.js"></script>

    <!-- ファーストビュー（画像5枚スライド）用 -->
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery-2.0.0.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.bxslider.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/js/sin.js"></script>
</body>

</html>