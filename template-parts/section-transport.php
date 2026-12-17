<?php
/** Horaire intermunicipal de la page d'accueil. */
$trips = innovlatuque_transport_schedule();
?>
<section class="site-width transport" id="transport">
	<h2 class="section-heading" data-lang="busTitle">Transport intermunicipal</h2>
	<?php if ( $trips ) : ?>
		<p data-lang="busNote">Horaire régulier · Aucun départ indiqué le samedi.</p>
		<?php foreach ( array_chunk( $trips, 2 ) as $index => $pair ) : ?>
			<details>
				<?php if ( 0 === $index ) : ?>
					<summary data-lang="busWeek">Du lundi au jeudi</summary>
				<?php else : ?>
					<summary data-lang="busWeekend">Vendredi et dimanche</summary>
				<?php endif; ?>
				<div class="transport-routes">
					<?php foreach ( $pair as $trip ) : ?>
						<div>
							<h3><?php echo esc_html( key( $trip ) . ' → ' . array_key_last( $trip ) ); ?></h3>
							<dl>
								<?php foreach ( $trip as $stop => $time ) : ?>
									<div><dt><?php echo esc_html( $stop ); ?></dt><dd><?php echo esc_html( $time ); ?></dd></div>
								<?php endforeach; ?>
							</dl>
						</div>
					<?php endforeach; ?>
				</div>
			</details>
		<?php endforeach; ?>
	<?php else : ?>
		<p data-lang="busError">L’horaire est temporairement indisponible ici.</p>
	<?php endif; ?>
<div class="bus-info">
<h3 data-lang="busFares">Tarifs dans les deux sens</h3><strong data-lang="busCash">Argent comptant seulement</strong>
<div class="bus-grid">
<div><h4>La Tuque ↔ Trois-Rivières / Grand-Mère / Shawinigan</h4><div class="bus-price"><span data-lang="busType0">Adulte</span><b>30 $</b></div><div class="bus-price"><span data-lang="busType1">Aîné</span><b>25 $</b></div><div class="bus-price"><span data-lang="busType2">Étudiant</span><b>20 $</b></div><div class="bus-price"><span data-lang="busType3">Enfant de 5 à 12 ans</span><b>15 $</b></div></div>
<div><h4>Shawinigan / Grand-Mère ↔ Trois-Rivières</h4><div class="bus-price"><span data-lang="busType0">Adulte</span><b>15 $</b></div><div class="bus-price"><span data-lang="busType1">Aîné</span><b>15 $</b></div><div class="bus-price"><span data-lang="busType2">Étudiant</span><b>15 $</b></div><div class="bus-price"><span data-lang="busType3">Enfant de 5 à 12 ans</span><b>10 $</b></div></div>
<div><h4>La Tuque ↔ Mattawin / St-Roch<br>Mattawin / St-Roch ↔ Trois-Rivières</h4><div class="bus-price"><span data-lang="busType0">Adulte</span><b>25 $</b></div><div class="bus-price"><span data-lang="busType1">Aîné</span><b>20 $</b></div><div class="bus-price"><span data-lang="busType2">Étudiant</span><b>20 $</b></div><div class="bus-price"><span data-lang="busType3">Enfant de 5 à 12 ans</span><b>15 $</b></div></div>
</div><span data-lang="busKids">Gratuit pour les 0 à 4 ans. Les enfants doivent être accompagnés d’un adulte.</span>
<h3 data-lang="busStops">Embarquement et débarquement</h3><div class="bus-grid">
<div><h4>La Tuque</h4>Gare de La Tuque<br>550, rue St-Louis<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=47.4394691,-72.7826298" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
<div><h4>Mattawin</h4>Auberge de la Rivière Mattawin<br>3911, route 155<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=46.8999804,-72.9284121" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
<div><h4>St-Roch de Mékinac</h4>Harnois<br>1041, route Ducharme<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=46.8055398,-72.7708394" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
<div><h4>Grand-Mère</h4>Alimentation Couche-Tard<br>800, avenue de Grand-Mère<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=46.6128844,-72.6954762" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
<div><h4>Shawinigan</h4>Shell Sélect<br>1563, boulevard Saint-Sacrement<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=46.5612774,-72.7410397" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
<div><h4>Trois-Rivières</h4>Gare d’autocars de Trois-Rivières<br>275, rue Saint-Georges<br><a href="https://www.google.com/maps/dir/?api=1&amp;destination=46.3401307,-72.5427335" target="_blank" rel="noopener"><span data-lang="busMap">Itinéraire ↗</span></a></div>
</div><span data-lang="busHelp">Autre trajet ou mobilité réduite ? Appelez le CTACHSM. Réservez une semaine à l’avance en cas de mobilité réduite.</span> <a href="tel:+18195236004">819 523-6004</a>
</div>
	<a href="<?php echo esc_url( INNOVLATUQUE_CTACHSM ); ?>" data-lang="busLink">Consulter l’horaire et les points d’embarquement du CTACHSM</a>
</section>
