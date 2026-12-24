<?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetPageProperty("description", "Российский производитель огнезащитных и изоляционных материалов МБО и МБО-VENT. Полный цикл, контроль качества, поставки по РФ.");
$APPLICATION->SetPageProperty("title", "О компании Veles Group");

$APPLICATION->SetTitle("О компании");

?>


    <div class="intec-content">
	<div class="intec-content-wrapper">

        <div class="video-block">

                <style>
                    #mute-toggle-btn{
                        display: block;
                        width: 150px;
                        color:#fff;
                        background: #81ae64 !important;
                        border:none;
                        transition: all 0.3s;
                        margin-top: 12px;
                        cursor: pointer;
                        padding: 7px;
                        border-radius:2px;
                    }
                    #mute-toggle-btn:hover{
                        background: #9cc085 !important;
                    }

                    @media (max-width:1100px) {
                        .video-block iframe {
                            display: block;
                            width: 100%;
                            height: auto;          /* ← критично: без этого aspect-ratio не сработает */
                            aspect-ratio: 16 / 9;  /* пропорции видео 720×405 ≈ 16:9 */
                            border: none;
                        }
                    }
                    /*@media (max-width:991px){
                        .video-block iframe{
                            height: 315px;
                        }
                    }
                    @media (max-width:768px){
                        .video-block iframe{
                            height: 240px;
                        }
                    }
                    @media (max-width:720px){
                        .video-block iframe{
                            height: 390px;
                        }

                    }
                    @media (max-width:576px){
                        .video-block iframe{
                            height: 290px;
                        }
                    }
                    @media (max-width:480px){
                        .video-block iframe{
                            height: 2500px;
                        }
                    }
                    @media (max-width:400px){
                        .video-block iframe{
                            width: 100%;
                            aspect-ratio: 2 / 1;   /* ширина : высота = 2 : 1, значит высота = 50% ширины */
                        }

                    }*/
                </style>


                <!-- Плеер Rutube -->
                <iframe
                        id="rutube-player"
                        width="720"
                        height="405"
                        src="https://rutube.ru/play/embed/0781ea43c3e08506d998877c87338da0/"
                        style="border: none;"
                        allow="clipboard-write; autoplay"
                        allowFullScreen>
                </iframe>

                <!-- Кнопка для управления звуком -->
                <button id="mute-toggle-btn" style="margin-top: 10px;">Включить звук</button>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const player = document.getElementById('rutube-player');
                        const toggleBtn = document.getElementById('mute-toggle-btn');

                        // Состояние: изначально видео запускается без звука
                        let isMuted = true;

                        // Функция для отправки команд плееру
                        function sendCommand(commandType) {
                            const message = JSON.stringify({ type: commandType, data: {} });
                            player.contentWindow.postMessage(message, '*');
                        }

                        // Обновление текста кнопки в зависимости от состояния
                        function updateButtonLabel() {
                            if (isMuted) {
                                toggleBtn.textContent = 'Включить звук';
                            } else {
                                toggleBtn.textContent = 'Выключить звук';
                            }
                        }

                        // Автозапуск без звука после загрузки плеера
                        player.addEventListener('load', function () {
                            setTimeout(() => {
                                sendCommand('player:mute'); // Выключаем звук
                                sendCommand('player:play'); // Запускаем воспроизведение
                                isMuted = true;
                                updateButtonLabel();
                            }, 500);
                        });

                        // Обработчик кнопки: переключаем звук
                        toggleBtn.addEventListener('click', function () {
                            if (isMuted) {
                                sendCommand('player:unMute');
                                isMuted = false;
                            } else {
                                sendCommand('player:mute');
                                isMuted = true;
                            }
                            updateButtonLabel();
                        });
                    });
                </script>

        </div>

		<div class="intec-ui-picture">

 <img alt="О компании.png" src="/upload/medialibrary/3f6/koc1e74tw190w2jozwk3xpegjnvw5a3x.png" title="О компании.png">
		</div>

		<div class="intec-ui-p-t-5 intec-ui-p-b-40" style="border-bottom: 1px solid #F2F2F2">
			<h2>
			О компании ВЕЛЕС ГРУПП </h2>
			<p style="line-height: 1.7; color: #808080">
				 ВЕЛЕС ГРУПП –&nbsp;развивающийся российский производитель высококачественных негорючих&nbsp;теплозвукоизоляционных материалов и огнезащитных&nbsp;материалов на основе базальта МБО и МБО-VENT.&nbsp;
			</p>
			<div class="intec-ui-p-t-5" style="overflow: hidden">
				<div class="intec-grid intec-grid-i-h-16 intec-grid-i-v-12 intec-grid-768-wrap">
					<div class="intec-grid-item-3 intec-grid-item-768-2 intec-grid-item-500-1">
						<div class="intec-grid intec-grid-nowrap intec-grid-a-v-start intec-grid-i-8">
							<div class="intec-grid-item-auto intec-ui-picture intec-cl-svg-path-stroke">
							</div>
							<div class="intec-grid-item">
								<div style="line-height: 1.25">
									 Сертификация
								</div>
								<div style="font-size: 14px; line-height: 18px; color: #808080; margin-top: 8px">
									 Соответствие ФЗ-123
								</div>
							</div>
						</div>
					</div>
					<div class="intec-grid-item-3 intec-grid-item-768-2 intec-grid-item-500-1">
						<div class="intec-grid intec-grid-nowrap intec-grid-a-v-start intec-grid-i-8">
							<div class="intec-grid-item-auto intec-ui-picture intec-cl-svg-path-stroke">
							</div>
							<div class="intec-grid-item">
								<div style="line-height: 1.25">
									 Менеджмент качества
								</div>
								<div style="font-size: 14px; line-height: 18px; color: #808080; margin-top: 8px">
									 Соблюдение при производстве ISO 9001 — 2008
								</div>
							</div>
						</div>
					</div>
					<div class="intec-grid-item-3 intec-grid-item-768-2 intec-grid-item-500-1">
						<div class="intec-grid intec-grid-nowrap intec-grid-a-v-start intec-grid-i-8">
							<div class="intec-grid-item-auto intec-ui-picture intec-cl-svg-path-stroke">
							</div>
							<div class="intec-grid-item">
								<div style="line-height: 1.25">
									 Широкий ассортимент в наличии
								</div>
								<div style="font-size: 14px; line-height: 18px; color: #808080; margin-top: 8px">
									 Быстрые сроки изготовления
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="intec-ui-p-t-5 intec-ui-p-b-20" style="border-bottom: 1px solid #F2F2F2">
			<h3>
			Производство и качество&nbsp;</h3>
			<div style="color: #808080; line-height: 1.6;">
				<p>
					 Предприятие полного цикла производства супертонкого базальтового волокна находится в г. Воткинск. При производстве не используются минеральные, фенол-связующие добавки, что делает материал безопасным для здоровья человека и для экологии.
				</p>
				<p>
					 Вся поставляемая продукция Велес групп проходит строгий контроль качества, сертифицирована&nbsp;и соответствует требованиям Федерального закона №123 «Технический регламент о требованиях пожарной безопасности».&nbsp;
				</p>
				<p>
					 ВЕЛЕС ГРУПП – компания профессионалов, готовая решить самые сложные задачи основываясь на передовых технологиях, опыте и потребностях заказчика. Мы готовы помочь в разработке и согласовании проекта, оказать поддержку при сдаче объекта.
				</p>
				<p>
					 ВЕЛЕС ГРУПП активно расширяет региональную сеть и увеличивает производственные мощности. География поставок – вся Россия и ближайшее зарубежье. Мы готовы брать на себя заботу об оперативности и своевременной доставке.
				</p>
			</div>
		</div>
		<div class="intec-ui-p-t-5">
			<h3>
			Наши гарантии и преимущества </h3>
			<p style="line-height: 1.7; color: #808080">
				 Основной задачей&nbsp;выпуска продукции является&nbsp;качество, этому на предприятии уделяется особое внимание. Приобретая нашу продукцию, Вы получаете гарантию высочайшего качества продукции.
			</p>
			<ul style="color: #808080; line-height: 1.6">
				<li>
				<p>
					 Достойный выбор огнезащитных материалов и оборудование собственного производства.
				</p>
 </li>
				<li>
				<p>
					 Производство огнезащитных материалов построено по принципу полного цикла. Собственная производственная площадка - гарантия надежности и стабильности.
				</p>
 </li>
				<li>
				<p>
					 Постоянное наличие огнезащитного&nbsp;материала на складах в регионах РФ.
				</p>
 </li>
				<li>
				<p>
					 Вся предлагаемая нами продукция сертифицирована.
				</p>
 </li>
				<li>
				<p>
					 Заказы исполняются в указанные&nbsp;сроки, оказываем консультации по правильному подбору огнезащитного материала и оборудования.
				</p>
 </li>
				<li>
				<p>
					 Индивидуальный подход к каждому клиенту.
				</p>
				</li>
			</ul>
		</div>
	</div>
</div>
 <br><?php require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php') ?>