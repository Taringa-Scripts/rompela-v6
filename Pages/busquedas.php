<?php if(!defined($config['define'])) { header('Location: /index.php'); }?>
<div class="ct-data" style="padding:20px 30px">
	<h2>¡Hola!</h2>
	<p>Buscamos ChilePirateros con ganas de brindar sus servicios laborales.
		<br>Siempre nos interesa conocer gente apasionada por Internet, con talento, iniciativa y buenas ideas, que tenga la personalidad y muy buena onda.
		<br>Si querés formar parte de nuestro equipo envianos un e-mail con tu portfolio o tu CV indicando el código de referencia de la búsqueda</p>
	<p>busquedas@<?=$config['script_name2']?>.com</p>
	<h4>Buscamos...</h4>
	<p>
		<a class="offer-pill" href="#AUX CONTABLE">Auxiliar Contable</a>
		<a class="offer-pill" href="#PHP/FB">Programadores PHP</a>
		<a class="offer-pill" href="#SA/LIN">Administrador de servidores Linux</a>
		<a class="offer-pill" href="#DIS/UI">Diseñador UI/UX</a>
		<a class="offer-pill" href="#VENTAS">Ejecutivo de ventas</a>
	</p>
	<div class="offer">
		<a name="AUX CONTABLE"></a>
		<h3>Auxiliar Contable (REF: AUX CONTABLE)</h3>
		<p>Buscamos un estudiante de 2° año en Lic. en Administración o Contador Público para el desempeño de tareas principalmente contables. Es una oportunidad ideal para
			quienes quieren hacer sus primeras experiencias en el área. El puesto de trabajo es FULLTIME.</p>
		<h4>Requisitos</h4>
		<ul>
			<li>Sexo masculino</li>
			<li>Tener entre 7 y 15 materias aprobadas</li>
		</ul>
		<h4>Deseado (no excluyente)</h4>
		<ul>
			<li>Experiencia en cociliaciones</li>
			<li>Nociones del sistema TANGO módulo Gestión.</li>
		</ul>
		<p></p>
	</div>
	<div class="offer">
		<a name="PHP/FB"></a>
		<h3>Programadores PHP (REF: PHP/FB)</h3>
		<p>Persona proactiva y responsable apasionada por el desarrollo y las nuevas tecnologías con ganas de afrontar importantes desafíos
			<br>Deberá vivir en Capital Federal o Gran Buenos Aires.</p>
		<h4>Funciones</h4>
		<ul>
			<li>Desarrollo de nuevas herramientas optimizadas para recibir alto tráfico</li>
			<li>Mantenimiento y optimización</li>
			<li>Aporte de nuevas ideas</li>
			<li>Creación de valor junto a un equipo de trabajo altamente integrado</li>
		</ul>
		<h4>Requisitos</h4>
		<ul>
			<li>Disponibilidad Full time</li>
			<li>Experiencia mínima de 2 años en programación PHP</li>
			<li>Conocimientos de MySQL y Javascript</li>
		</ul>
		<p></p>
	</div>
	<div class="offer">
		<a name="SA/LIN"></a>
		<h3>Administrador de servidores Linux (REF: SA/LIN)</h3>
		<p>Buscamos un Administrador de Servidores LINUX con experiencia y muchas ganas de seguir desarrollándose profesionalmente.
			<br>Deberá vivir en Capital Federal o Gran Buenos Aires.</p>
		<h4>Requisitos</h4>
		<ul>
			<li>Disponibilidad Full time</li>
			<li>Conocimientos en HTTP y SQL</li>
		</ul>
		<h4>Deseado (no excluyente)</h4>
		<ul>
			<li>Conocimientos en PHP, Perl, Bash y Python</li>
			<li>Inglés avanzado</li>
		</ul>
		<p></p>
	</div>
	<div class="offer">
		<a name="DIS/UI"></a>
		<h3>Diseñador UI/UX (REF: DIS/UI)</h3>
		<p>Buscamos una persona capaz de generar nuevas ideas y llevarlas a cabo dentro de un equipo altamente integrado. El puesto de trabajo es fulltime y presencial. Estamos
			en la zona de Recoleta (CABA)</p>
		<h4>Funciones</h4>
		<ul>
			<li>Diseño de nuevas herramientas optimizadas para recibir alto tráfico</li>
			<li>Optimización de sitios para buscadores</li>
			<li>Maquetación</li>
			<li>Generación de nuevas ideas</li>
		</ul>
		<h4>Requisitos</h4>
		<ul>
			<li>Manejo fluido de Photoshop</li>
			<li>Actitud proactiva</li>
		</ul>
		<h4>Deseado (no excluyente)</h4>
		<ul>
			<li>Experiencia en desarrollo de nuevos proyectos online</li>
		</ul>
		<p></p>
	</div>
	<div class="offer">
		<a name="VENTAS"></a>
		<h3>Ejecutivo de ventas (REF: VENTAS)</h3>
		<p>Buscamos gente activa, dinámica y con clara actitud decidida. Te ofrecemos un excelente clima de trabajo, ideal para seguir desarrollándote. El puesto de trabajo
			es fulltime y presencial. Estamos en la zona de Recoleta (CABA)</p>
		<h4>Requisitos</h4>
		<ul>
			<li>Experiencia en ventas</li>
			<li>Generación de empatía</li>
			<li>Alcance de metas</li>
		</ul>
		<h4>Deseado (no excluyente)</h4>
		<ul>
			<li>Experiencia en el rubro publicidad</li>
			<li>Inglés avanzado</li>
			<li>Portugués medio</li>
		</ul>
		<p></p>
	</div>
</div>
<style>
#main {
	background: #fff;
}
.offer {
	margin-top: 70px !important;
}
a.offer-pill {
	color: #fff;
	background: #aaa;
	font-weight: normal;
	text-shadow: none;
	padding: 8px 12px 7px;
	border-radius: 5px;
}
</style>