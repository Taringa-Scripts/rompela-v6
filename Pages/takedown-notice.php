<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
?>
<div id="main-col">
	<div id="full-col">
		<div class="ct-data">
			<div class="title clearfix">
				<h2>Report Abuse - DMCA</h2>
			</div>
			<ul class="anchor-list">
				<li><a href="#take-down-notices">Take down notices</a></li>
				<li><a href="#notice-to-owners-of-copyrighted-works">Notice to Owners of Copyrighted Works</a></li>
				<li><a href="#how-to-write-a-proper-dmca-notice">How to Write a Proper DMCA Notice</a></li>
				<li><a href="#sending-the-proper-dmca-notice-to-the-designated-agent">Sending The Proper DMCA Notice to the Designated Agent</a></li>
				<li><a href="#what-we-do-when-we-receive-a-proper-dmca-notice">What We Do When We Receive A Proper DMCA Notice</a></li>
				<li><a href="#notice-and-takedown-procedure">Notice and Takedown Procedure</a></li>
				<li><a href="#writing-and-submitting-a-counter-notification">Writing and Submitting a Counter-notification</a></li>
				<li><a href="#writing-a-counter-notification">Writing a Counter-notification</a></li>
				<li><a href="#sending-a-counter-notification">Sending the Counter-notificatiodn</a></li>
				<li><a href="#repeat-infringers">Repeat Infringers</a></li>
				<li><a href="#policy-with-regard-to-non-compliant-communications">Policy With Regard To Non-Compliant Communications</a></li>
			</ul>

			<a name="take-down-notices" class="anchor"></a>
			<h3>Take down notices</h3>
			<p><?=$config['script_name']?> is an Online Service Provider. It's respects the legitimate rights of copyrights owners, and has adopted an efficient notice and takedown procedure as required by the DMCA and described herein. This policy is intended to guide copyright owners in utilizing that procedure, and also to guide webmasters in restoring access to websites that are disabled due to mistake.</p>

			<a name="notice-to-owners-of-copyrighted-works" class="anchor"></a>
			<h3>Notice to Owners of Copyrighted Works</h3>
			<p>The DMCA provides a legal procedure by which you can request any Online Service Provider to disable access to a website where your copyrighted work(s) are appearing without your permission. There are two parts to the legal procedure: (1) Writing a Proper DMCA Notice, and (2) Sending the Proper DMCA Notice to Alphaupload Designated Agent.</p>

			<a name="how-to-write-a-proper-dmca-notice" class="anchor"></a>
			<h3>How to Write a Proper DMCA Notice</h3>
			<p>	A Proper DMCA Notice will notify <?=$config['script_name']?> of particular facts in a document signed under penalty of perjury. We refer to this as a "Proper DMCA Notice". To Write a Proper DMCA notice, please provide the following information:</p>
			<ul>
				<li>Identify yourself as either:
					<ul>
						<li>The owner of a copyrighted work(s), or</li>
						<li>A person authorized to act on behalf of the owner of an exclusive right that is allegedly infringed.</li>
					</ul>
				</li>
				<li>State your contact information, including your TRUE NAME, street address, telephone number, and email address.</li>
				<li>Identify the copyrighted work that you believe is being infringed, or if a large number of works are appearing at a single website, a representative list of the works.</li>
				<li>Identify the material that you claim is infringing your copyrighted work, to which you are requesting that <?=$config['script_name']?> disable access over the World Wide Web.</li>
				<li>Identify the location of the material on the World Wide Web by providing information reasonably sufficient to permit <?=$config['script_name']?> to locate the material. That meaning the URL of the content. </li>
				<li>State that you have a good faith belief that use of the material in the manner complained of is not authorized by the copyright owner, its agents, or the law.</li>
				<li>State that the information in the notice is accurate, under penalty of perjury. Sign the notice with either a physical or electronic signature.</li>
			</ul>

			<a name="sending-the-proper-dmca-notice-to-the-designated-agent" class="anchor"></a>
			<h3>Sending The Proper DMCA Notice to the Designated Agent</h3>
			<p>To exercise your DMCA rights, you must send your Proper DMCA Notice to the following agent designated by <?=$config['script_name']?> (the "Designated Agent".) The contact information for <?=$config['script_name']?>'s Designated Agent is: <?=$config['dmca_email']?>
			<a name="what-we-do-when-we-receive-a-proper-dmca-notice" class="anchor"></a>
			</p><h3>What We Do When We Receive A Proper DMCA Notice</h3>
			<p><?=$config['script_name']?> will follow the procedures provided in the DCMA, which prescribed a notice and takedown procedure, subject to the webmaster's right to submit a Counter-notification claiming lawful use of the disabled works.</p>

			<a name="notice-and-takedown-procedure" class="anchor"></a>
			<h3>Notice and Takedown Procedure</h3>
			<p>It is expected that all users of any part of the <?=$config['script_name']?> system will comply with applicable copyright laws. However, if <?=$config['script_name']?> is notified of claimed copyright infringement, or otherwise becomes aware of facts and circumstances from which infringement is apparent, it will respond expeditiously by removing, or disabling access to, the material that is claimed to be infringing or to be the subject of infringing activity. <?=$config['script_name']?> will comply with the appropriate provisions of the DMCA in the event a counter notification is received by its Designated Agent. Notice to Users of <?=$config['script_name']?> Systems</p>
			<p>Pursuant to the Terms of Service Agreement you agreed to when you were permitted to become a System User, you are required to use only lawfully-acquired creative works as website content, and your website may be disabled upon receipt of notice that infringing material is appearing there. <?=$config['script_name']?> also respects the legitimate interests of webmasters in utilizing media content lawfully, being permitted to present a response to claims of infringement, and obtaining timely restoration of access to a website that has been disabled due to a copyright complaint. Your System Use privileges will also be suspended. You may protest a DMCA notice by submitting a Counter-notification as described below.</p>

			<a name="writing-and-submitting-a-counter-notification" class="anchor"></a>
			<h3>Writing and Submitting a Counter-notification</h3>
			<p>If access to your website is disabled due to operation of the <?=$config['script_name']?> notice and takedown procedure described above, and you believe the takedown was improper, you must submit a Counter-notification.</p>

			<a name="writing-a-counter-notification" class="anchor"></a>
			<h3>Writing a Counter-notification</h3>
			<p>To Write a Proper Counter-notification, please provide the following information:</p>
			<ul>
				<li>State that access to your website was disabled due to operation of the notice and takedown procedure.</li>
				<li>Identify the material that has been removed and designate its URL prior to removal.</li>
				<li>State, under penalty of perjury:
					<ul>
						<li>Your name, address, and telephone number,</li>
						<li>That you have a good faith belief that the material was removed or disabled as result of mistake or misidentification of the material,"</li>
						<li>That you consent to the jurisdiction of the Federal District Court for the judicial district in which the address is located."</li>
					</ul>
				</li>
			</ul>

			<a name="sending-a-counter-notification" class="anchor"></a>
			<h3>Sending the Counter-notification</h3>
			<p>To exercise your DMCA rights, you must send your Counter-notification to the "Designated Agent" for <?=$config['script_name']?> , whose contact information is: <?=$config['dmca_email']?></p>

			<a name="repeat-infringers" class="anchor"></a>
			<h3>Repeat Infringers</h3>
			<p><?=$config['script_name']?> may, in its discretion, use all appropriate means to terminate user access to its system or network who are repeat infringers. Accommodation of Standard Technical Measures</p>
			<p>It is <?=$config['script_name']?>'s policy to accommodate and not interfere with standard technical measures it determines are reasonable under the circumstances, i.e., technical measures that are used by copyright owners to identify or protect copyrighted works.</p>

			<a name="policy-with-regard-to-non-compliant-communications" class="anchor"></a>
			<h3>Policy With Regard To Non-Compliant Communications</h3>
			<p><?=$config['script_name']?> has discretion to handle non-compliant notices in whatever manner appears to be reasonable given the circumstances presented. Submission of Misleading Information</p>
			<p>The submission of misleading information of any sort in a notification or counter-notification submitted to <?=$config['script_name']?> voids any claim of right made by the submitting party.</p>

		</div>
	</div>
</div>
<div id="sidebar" class="list">
	<ul>
		<li><a href="/protocolo/">Protocolo</a></li>
		<li><a href="http://ayuda.i<?=$config['script_name']?>" target="_blank">Ayuda</a></li>
		<li><a href="/denuncia-publica/">Denuncia pública</a></li>
		<li><a class="active" href="/takedown-notice.php">Report Abuse - DMCA (english)</a></li>
		<li><a href="/terminos-y-condiciones/">Términos y condiciones</a></li>
		<li><a href="/privacidad-de-datos/">Privacidad de datos</a></li>
		<li><a href="http://www.<?=$config['script_name']?>/juegos/about/legal.php" class="first">Terminos <?=$config['script_name']?> Juegos</a></li>
	</ul>
</div>