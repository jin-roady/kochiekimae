<?php
/*
 Template Name:空港連絡バス（Leaflet版｜停留所クリックで「のりば/おりば」2点表示）
 */
?>

<?php get_header(); ?>

<div id="content">
  <div id="head-image">
    <h1><img src="./images/09_airportbus_top.jpg" alt="空港連絡バス　高知駅バスターミナル～高知空港" /></h1>
  </div>

  <div id="inner-content" class="wrap cf">
    <main id="main" class="m-all t-2of3 d-2col cf" role="main">

      <section id="section01" class="entry-content cf">
        <img src="./images/09_point.png" alt="ここがポイント" />
      </section>

      <section id="section02" class="entry-content cf">
        <h2>時刻表</h2>
        <div>
          <?php disp_timetable(); ?>
        </div>
        <br>
      </section>

      <!-- ===== 停留所 & 地図（Leaflet + OSM） ===== -->
      <section id="section03" class="entry-content cf">
        <h2>停留所</h2>

        <!-- Leaflet（このページのみ読み込み） -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <!-- ★ズームボタン（+/-）がテーマJSの「#リンク処理」でページトップに飛ぶのを防ぐため、
             Leaflet標準ズーム（aタグ）をやめてbuttonで自前実装する -->
        <style>
          /* 既存デザインを壊さず、Leaflet標準っぽい見た目に寄せる */
          #map-canvas .leaflet-bar button {
            width: 30px;
            height: 30px;
            line-height: 28px;
            background: #fff;
            border: 0;
            border-bottom: 1px solid #ccc;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
          }

          #map-canvas .leaflet-bar button:last-child {
            border-bottom: 0;
          }

          #map-canvas .leaflet-bar button:hover {
            background: #f4f4f4;
          }

          #map-canvas .leaflet-bar button:focus {
            outline: none;
          }
        </style>

        <div class="flex">
          <div>
            <h3>ご覧になりたい停留所名をクリックして下さい。<br />下の枠に詳細地図が表示されます。</h3>
          </div>
          <div id="sidenote">
            <img style="vertical-align: middle;" src="./images/09_stop_nobori.png" alt="上り" />&nbsp;乗車のみ可（途中下車不可）<br />
            <img style="vertical-align: middle;" src="./images/09_stop_kudari.png" alt="下り" />&nbsp;降車のみ可（途中乗車不可）
          </div>
        </div>

        <div id="route-map" class="flex f-wrap">
          <div><a class="busstop" href="1"><img src="./images/09_stop01.png" alt="高知駅バスターミナル" /></a></div>
          <div><a class="busstop" href="2"><img src="./images/09_stop02.png" alt="高知駅前" /></a></div>

          <!-- ★ 高知橋：下り矢印を非表示（スキップ区間） -->
          <div class="kochi-bridge">
            <a class="busstop" href="3"><img src="./images/09_stop03.png" alt="高知橋" /></a>
          </div>

          <!-- ★ 蓮池町通：長い青線を表示（スキップ開始） -->
          <div class="hasuike-under">
            <a class="busstop" href="4"><img src="./images/09_stop04.png" alt="蓮池町通" /></a>
          </div>

          <!-- ★ 北はりまや橋：下り矢印を非表示（スキップ終点） -->
          <div class="down-long">
            <a class="busstop" href="5"><img src="./images/09_stop05.png" alt="北はりまや橋" /></a>
          </div>

          <!-- ★ はりまや橋/はりまや橋観光バスターミナル：通常の下り矢印を表示 -->
          <div class="harimaya-group">
            <a class="busstop" href="6"><img src="./images/09_stop06.png" alt="はりまや橋" /></a><br />
            <a class="busstop" href="7"><img src="./images/09_stop07.png" alt="はりまや橋観光バスターミナル" /></a>
          </div>

          <!-- 菜園場：下り矢印を表示 -->
          <div class="saien-ba">
            <a class="busstop" href="8"><img src="./images/09_stop08.png" alt="菜園場" /></a>
          </div>
          <div><a class="busstop" href="9"><img src="./images/09_stop09.png" alt="宝永町" /></a></div>

          <div>
            <a class="busstop" href="10"><img src="./images/09_stop10.png" alt="知寄町二丁目" /></a><br />
            <a class="busstop" href="11"><img src="./images/09_stop11.png" alt="知寄町" /></a>
          </div>

          <div><img src="./images/09_stop12.png" alt="東部自動車場" /></div>
          <div><a class="busstop" href="12"><img src="./images/09_stop13.png" alt="高知龍馬空港" /></a></div>
        </div>

        <div id="map">
          <p>【路線地図】空港連絡バスの始点から終点までのバス停地図です</p>

          <!-- Leafletは高さ必須 -->
          <div id="map-canvas" style="width:100%;height:520px;border-radius:6px;">地図を読み込み中...</div>
        </div>

        <div id="attention">
          <p>【注意事項】</p>
          <p>
            ※所要時間は「高知駅バスターミナル」～「高知龍馬空港」間で約25分となっております。<br />
            ※朝夕のラッシュ時は多少の遅延が生じる場合がございます。お時間に余裕をもたれてご利用下さいますようお願いします。<br />
            ※航空機の出発時刻との接続運行はしておりません。予めご了承下さい。<br />
          </p>
        </div>

        <script>
          (function() {
            if (!window.L) return;

            const STOPS = {
              1: {
                name: "高知駅バスターミナル",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.56746228704525,
                  lng: 133.54447531757853
                }]
              },
              2: {
                name: "高知駅前",
                points: [{
                    label: "のりば",
                    lat: 33.56617071877169,
                    lng: 133.54477538669354
                  },
                  {
                    label: "おりば",
                    lat: 33.56594821392875,
                    lng: 133.54455321535914
                  }
                ]
              },
              3: {
                name: "高知橋",
                points: [{
                    label: "のりば",
                    lat: 33.56470434101035,
                    lng: 133.5436434416416
                  },
                  {
                    label: "おりば",
                    lat: 33.564565526328124,
                    lng: 133.54331512926439
                  }
                ]
              },
              4: { // 蓮池町通（のりばのみ）
                name: "蓮池町通",
                points: [{
                  label: "のりば",
                  lat: 33.56276729847956,
                  lng: 133.5434592648776
                }]
              },
              5: {
                name: "北はりまや橋",
                points: [{
                    label: "のりば",
                    lat: 33.5614502976768,
                    lng: 133.54328808637993
                  },
                  {
                    label: "おりば",
                    lat: 33.56053587103963,
                    lng: 133.54285810986477
                  }
                ]
              },
              6: {
                name: "はりまや橋",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.55957754296634,
                  lng: 133.54358952950625
                }]
              },
              7: {
                name: "はりまや橋観光バスターミナル",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.55927443251809,
                  lng: 133.54541929910576
                }]
              },
              8: {
                name: "菜園場",
                points: [{
                    label: "のりば",
                    lat: 33.559136051339436,
                    lng: 133.54956406174014
                  },
                  {
                    label: "おりば",
                    lat: 33.559022451937864,
                    lng: 133.54788935806494
                  }
                ]
              },
              9: {
                name: "宝永町",
                points: [{
                    label: "のりば",
                    lat: 33.55879560416297,
                    lng: 133.5541654471402
                  },
                  {
                    label: "おりば",
                    lat: 33.55860473109123,
                    lng: 133.5533154513966
                  }
                ]
              },
              10: {
                name: "知寄町二丁目",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.558138518305746,
                  lng: 133.56068265471367
                }]
              },
              11: {
                name: "知寄町",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.55786708543266,
                  lng: 133.56106660146858
                }]
              },
              12: {
                name: "高知龍馬空港",
                points: [{
                  label: "のりば/おりば",
                  lat: 33.54811616996432,
                  lng: 133.67391001591753
                }]
              }
            };

            // ★ Leafletの標準ズーム（aタグ）を使わない：テーマJSの「#リンクでスクロール」を回避
            const map = L.map("map-canvas", {
              scrollWheelZoom: false,
              zoomControl: false // ←ここが重要（標準ズームを消す）
            });

            L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
              maxZoom: 19,
              attribution: "&copy; OpenStreetMap contributors"
            }).addTo(map);

            // ★ button要素でズームコントロールを作る（ページトップへ飛ばない）
            const CustomZoom = L.Control.extend({
              options: {
                position: "topleft"
              },
              onAdd: function() {
                const container = L.DomUtil.create("div", "leaflet-bar");
                const zin = L.DomUtil.create("button", "", container);
                const zout = L.DomUtil.create("button", "", container);

                zin.type = "button";
                zout.type = "button";
                zin.setAttribute("aria-label", "ズームイン");
                zout.setAttribute("aria-label", "ズームアウト");
                zin.innerHTML = "+";
                zout.innerHTML = "−";

                // map操作中のクリック伝播を止める
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                L.DomEvent.on(zin, "click", (e) => {
                  L.DomEvent.stop(e);
                  map.zoomIn();
                });

                L.DomEvent.on(zout, "click", (e) => {
                  L.DomEvent.stop(e);
                  map.zoomOut();
                });

                return container;
              },
            });

            map.addControl(new CustomZoom());

            const markersById = {};
            const allMarkers = [];
            const allBounds = L.latLngBounds([]);

            Object.keys(STOPS).forEach((key) => {
              const id = Number(key);
              const stop = STOPS[id];
              markersById[id] = [];

              stop.points.forEach((p) => {
                const latlng = L.latLng(p.lat, p.lng);
                allBounds.extend(latlng);

                const marker = L.marker(latlng).addTo(map).bindPopup(
                  `<b>${escapeHtml(stop.name)}</b><br>${escapeHtml(p.label)}`, {
                    autoClose: false,
                    closeOnClick: false
                  }
                );

                marker.on("click", () => focusStop(id));
                markersById[id].push(marker);
                allMarkers.push(marker);
              });
            });

            if (allBounds.isValid()) {
              map.fitBounds(allBounds, {
                padding: [30, 30]
              });
            } else {
              map.setView([33.56, 133.54], 13);
            }

            setTimeout(() => map.invalidateSize(), 100);

            document.querySelectorAll("a.busstop").forEach((a) => {
              a.addEventListener("click", (e) => {
                e.preventDefault();
                const id = Number(String(a.getAttribute("href")).trim());
                focusStop(id);
              });
            });

            function focusStop(id) {
              const stop = STOPS[id];
              const list = markersById[id];
              if (!stop || !list || list.length === 0) return;

              allMarkers.forEach(m => m.closePopup());

              if (list.length >= 2) {
                const b = L.latLngBounds(list.map(m => m.getLatLng()));
                map.fitBounds(b, {
                  padding: [40, 40]
                });
              } else {
                map.setView(list[0].getLatLng(), 16, {
                  animate: true
                });
              }

              list.forEach(m => m.openPopup());
            }

            function escapeHtml(str) {
              return String(str)
                .replaceAll("&", "&amp;")
                .replaceAll("<", "&lt;")
                .replaceAll(">", "&gt;")
                .replaceAll('"', "&quot;")
                .replaceAll("'", "&#039;");
            }
          })();
        </script>
      </section>
      <!-- ===== /停留所 & 地図 ===== -->

      <section id="section04" class="entry-content cf">
        <h2>バス乗り場について</h2>
        <div id="bus-stop">
          <div>
            <h5>高知龍馬空港（２番のりば）</h5>
            <img src="./images/09_ap_map.png" alt="高知龍馬空港" />
            <div class="flex num4">
              <div><img src="./images/09_ap01.jpg" alt="乗場写真1" /></div>
              <div><img src="./images/09_ap02.jpg" alt="乗場写真2" /></div>
              <div><img src="./images/09_ap03.jpg" alt="乗場写真3" /></div>
              <div><img src="./images/09_ap04.jpg" alt="乗場写真4" /></div>
            </div>
          </div>
          <div>
            <h5>高知駅バスターミナル（北口バスターミナル6番のりば）</h5>
            <img src="./images/09_st_map.png" alt="JR高知駅１Fと空港連絡バスのりば" />
            <div class="flex f-between num5">
              <div><img src="./images/09_st01.jpg" alt="乗場写真1" /></div>
              <div><img src="./images/09_st02.jpg" alt="乗場写真2" /></div>
              <div><img src="./images/09_st03.jpg" alt="乗場写真3" /></div>
              <div><img src="./images/09_st04.jpg" alt="乗場写真4" /></div>
              <div><img src="./images/09_st05.jpg" alt="乗場写真5" /></div>
            </div>
          </div>
        </div>
      </section>

      <section id="section05" class="entry-content cf">
        <h2>運賃・お支払い方法について</h2>
        <div id="fare">
          <div>
            <h5>【運賃】</h5>
            <div class="flex">
              <div>
                <div class="table">
                  <div class="table-row">
                    <div class="table-cell"></div>
                    <div class="table-cell">区　　間</div>
                    <div class="table-cell">料　　金</div>
                  </div>
                  <div class="table-row">
                    <div class="table-cell">
                      <div>「知寄町」<br />「知寄町二丁目」</div>
                    </div>
                    <div class="table-cell">
                      <div>乗降以外の区間</div>
                    </div>
                    <div class="table-cell">一律<span class="large">900円</span><br /><span>(※450円)</span></div>
                  </div>
                  <div class="table-row">
                    <div class="table-cell">
                      <div>「知寄町」<br />「知寄町二丁目」</div>
                    </div>
                    <div class="table-cell">
                      <div>←→「高知龍馬空港」</div>
                    </div>
                    <div class="table-cell"><span class="large">800円</span><br /><span>(※400円)</span></div>
                  </div>
                </div>
                <div><span class="small">※小人・障がい者（介護者1名を含む）は半額運賃</span></div>
              </div>
              <div class="diagram">
                <img src="./images/09_unchin.png" alt="運賃" />
              </div>
            </div>
          </div>
          <div>
            <h5>【回数券】</h5>
            <p>便利でお得な空港連絡バス回数券（往復2枚綴り1,700円）を券売機にて販売しています。<br />
              ご不明な点は乗務員、または本社までお問い合わせ下さい。
            </p>
          </div>
          <div>
            <h5>【お支払い方法】</h5>
            <div class="table2">
              <div class="table-row">
                <div class="table-cell">
                  高知駅バスターミナル発→高知龍馬空港行き
                </div>
                <div class="table-cell">
                  先払い制
                </div>
                <div class="table-cell">
                  乗車時にお支払い下さい。
                </div>
              </div>
              <div class="table-row">
                <div class="table-cell">
                  高知龍馬空港発→高知駅バスターミナル行き
                </div>
                <div class="table-cell">
                  後払い制
                </div>
                <div class="table-cell">
                  バス停横の券売機で乗車券をお求めの上、<br />降車時にお支払い下さい。
                </div>
              </div>
            </div>
            <div><br><img src="./images/paypay_1.png" alt="運賃" width="150" />　PayPayでもお支払いいただけます</div>
          </div>
        </div>
      </section>

      <section id="section06" class="entry-content cf">
        <h2>その他</h2>
        <div id="others">
          <ul>
            <li>交通事情により多少の遅延が生じる場合があります。</li>
            <li>天候その他やむを得ず航空機の到着時刻が遅れる場合、バスの出発時刻を遅らせる場合があります。</li>
            <img class="guide" src="./images/09_guide_photo.jpg" alt="案内" />
            <li>走行中はシートベルトの着用をお願い致します。</li>
            <li>車内は全席禁煙となっております。ご協力下さい。</li>
            <li>大きなお荷物は出来る限りトランクへお預け下さい。</li>
            <li>ペット（愛玩動物）の持ち込みは固くお断りさせて頂きますので、予めご了承下さい。<br>
              （但し、盲導犬・介助犬及び聴導犬につきましてはこの限りではない。）
            </li>
          </ul>
          <ul>
            <li>高知龍馬空港の空の便についての情報は<br />下記ホームページで御覧下さい。<br />
              <dl>
                <dt>全日空（ANA)</dt>
                <dd><a href="//www.ana.co.jp/" target="_blank">http://www.ana.co.jp/</a></dd>
                <dt>日本航空（JAL)</dt>
                <dd><a href="//www.jal.co.jp/" target="_blank">http://www.jal.co.jp/</a></dd>
              </dl>
            </li>
          </ul>
        </div>
      </section>

    </main>

    <?php get_sidebar(); ?>
  </div>
</div>

<?php get_footer(); ?>