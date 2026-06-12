<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Project</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <img class="logo" src="images/logo" alt="logo">
        
        <nav>
            <ul class="nav-links">
                <li><a class="active" href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="ecoflux.html">Ecoflux</a></li>
                <li><a href="luminaria.html">Luminaria</a></li> 
                <li><a href="illuminate.html">Illuminate</a></li>
                <li><a href="cosmista.html">Cosmista</a></li>
                <li><a href="contact.html">Contact</a></li>
                
               
            </ul>
        </nav>
        <a class="cta" href="#"><button>Contact</button></a>
    </header>
    <section id="product1" class="section-p1">
     <h2>Explore Our World</h2>
     <h4>Welcome to JaeluxBlog</h4>
     <div class="pro-container">
        <div class="pro">
            <img src="" alt="">
            <div class="des">
                <h5>Ecoflux</h5>
                <p>Embracing a greener tomorrow, today. Dive into stories on eco-friendly living, sustainable innovations, 
            and the beauty of our planet.</p>
            </div>
        </div>
        <div class="pro">
            <img src="" alt="">
            <div class="des">
                <h5>Luminaria</h5>
                <p> Shines bright with insights on creativity, design, and the art of living.
                    Discover tips, trends, and inspiration to illuminate your passions</p>
            </div>
        </div>
        <div class="pro">
            <img src="" alt="">
            <div class="des">
                <h5>Illuminate</h5>
                <p>Shed light on the latest trends, tech, and ideas shaping our world.
                    Get informed, get inspired, and stay ahead.
                </p>
            </div>
        </div>
        <div class="pro">
            <img src="" alt="">
            <div class="des">
                <h5>Cosmista</h5>
                <p>Embark on a journey of self-discovery and global connection.
                   Explore stories on culture, travel, and the beauty of human experience.
                </p>
            </div>
        </div>
        <div class="pro">
            <img src="" alt="">
            <div class="des">
                <h5>More</h5>
                <p>At Jaelux, we're passionate about sparking conversations, sharing
                    knowledge, and inspiring positive change. Join our community and let's 
                    illuminate the world together.</p>
            </div>
        </div>
     </div>
    </section>
    
   
    
<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>