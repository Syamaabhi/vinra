<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vinra Style Website</title>

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#fff;color:#333}

/* HEADER */
header{
  display:flex;
  justify-content:space-between;
  padding:20px 60px;
  background:#000;
  color:#fff;
  position:sticky;
  top:0;
  z-index:1000;
}
header nav a{
  color:#fff;
  margin:0 15px;
  text-decoration:none;
}
header nav a:hover{color:#f5a623}

/* HERO SLIDER */
.hero-slider{position:relative;height:90vh;overflow:hidden;}
.slide{
  position:absolute;
  width:100%;
  height:100%;
  background-size:cover;
  background-position:center;
  opacity:0;
  transition:1s;
}
.slide.active{opacity:1;}

.slide .content{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  color:#fff;
  text-align:center;
  background:rgba(0,0,0,0.5);
  padding:30px;
  border-radius:10px;
}

.prev,.next{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  background:rgba(0,0,0,0.6);
  color:#fff;
  border:none;
  padding:10px 15px;
  cursor:pointer;
}
.prev{left:20px;}
.next{right:20px;}

/* SECTION */
.section{padding:70px 10%;text-align:center;}
h2{margin-bottom:20px}

/* GRID */
.grid{display:flex;gap:20px;margin-top:30px;flex-wrap:wrap;}

/* IMAGE CARDS */
.card-img{
  position:relative;
  flex:1;
  min-width:250px;
  overflow:hidden;
  border-radius:10px;
}
.card-img img{
  width:100%;
  height:260px;
  object-fit:cover;
  transition:0.5s;
}
.card-img:hover img{transform:scale(1.1);}
.overlay{
  position:absolute;
  bottom:0;
  background:rgba(0,0,0,0.6);
  color:#fff;
  width:100%;
  padding:15px;
}

/* BLOG */
.blog-card{
  flex:1;
  min-width:250px;
  background:#fff;
  border-radius:10px;
  overflow:hidden;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.blog-card img{
  width:100%;
  height:200px;
  object-fit:cover;
}
.blog-card h4{padding:15px}

/* STATS */
.stats{
  display:flex;
  justify-content:space-around;
  background:#111;
  color:#fff;
  padding:60px;
  flex-wrap:wrap;
}
.stat h2{color:#f5a623}

/* CTA */
.cta{
  background:linear-gradient(to right,#f5a623,#ff7e00);
  color:#fff;
  padding:60px;
  text-align:center;
}
.cta button{
  margin-top:20px;
  padding:12px 25px;
  background:#000;
  color:#fff;
  border:none;
}

/* FOOTER */
footer{
  background:#000;
  color:#aaa;
  text-align:center;
  padding:20px;
}

/* MOBILE */
@media(max-width:768px){
  .grid{flex-direction:column}
  header{padding:20px}
}
</style>
</head>

<body>

<header>
  <h2>Vinra Group</h2>
  <nav>
    <a href="#">Home</a>
    <a href="about.html">About</a>
    
  </nav>
</header>

<!-- HERO SLIDER -->
<section class="hero-slider">

  <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1505691723518-36a5ac3be353')">
    <div class="content">
      <h1>Luxury Living Spaces</h1>
      <p>Premium Villas & Apartments</p>
    </div>
  </div>

  <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1503387762-592deb58ef4e')">
    <div class="content">
      <h1>Modern Construction</h1>
      <p>Strong & Reliable</p>
    </div>
  </div>

  <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6')">
    <div class="content">
      <h1>Interior Excellence</h1>
      <p>Design That Inspires</p>
    </div>
  </div>

  <button class="prev">❮</button>
  <button class="next">❯</button>
</section>

<!-- REAL ESTATE -->
<section class="section" data-aos="fade-up">
  <h2>Real Estate</h2>
  <div class="grid">
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994">
      <div class="overlay">Luxury Villas</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1507089947368-19c1da9775ae">
      <div class="overlay">Apartments</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be">
      <div class="overlay">Communities</div>
    </div>
  </div>
</section>

<!-- CONSTRUCTION -->
<section class="section" data-aos="fade-up">
  <h2>Construction</h2>
  <div class="grid">
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e">
      <div class="overlay">Projects</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1599423300746-b62533397364">
      <div class="overlay">Infrastructure</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1581090700227-1e8b5a04a1bb">
      <div class="overlay">Quality</div>
    </div>
  </div>
</section>

<!-- INTERIOR -->
<section class="section" data-aos="fade-up">
  <h2>Interior Design</h2>
  <div class="grid">
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6">
      <div class="overlay">Living Room</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c">
      <div class="overlay">Bedroom</div>
    </div>
    <div class="card-img" data-aos="zoom-in">
      <img src="https://images.unsplash.com/photo-1582582494700-16f0a4df1c6c">
      <div class="overlay">Kitchen</div>
    </div>
  </div>
</section>

<!-- BLOG -->
<section class="section" data-aos="fade-up">
  <h2>Latest Blogs</h2>
  <div class="grid">
    <div class="blog-card" data-aos="fade-up">
      <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa">
      <h4>Real Estate Investment Tips</h4>
    </div>
    <div class="blog-card" data-aos="fade-up">
      <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511">
      <h4>Construction Guide</h4>
    </div>
    <div class="blog-card" data-aos="fade-up">
      <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf">
      <h4>Interior Trends</h4>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="stat"><h2>15+</h2><p>Years</p></div>
  <div class="stat"><h2>200+</h2><p>Projects</p></div>
  <div class="stat"><h2>500+</h2><p>Clients</p></div>
</section>

<!-- CTA -->
<section class="cta">
  <h2>Start Your Dream Project</h2>
  <button>Contact Us</button>
</section>

<footer>
  <p>© 2025 Vinra Group</p>
</footer>

<!-- JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({duration:1000,once:true});

// SLIDER
let slides=document.querySelectorAll('.slide');
let index=0;

function showSlide(i){
  slides.forEach(s=>s.classList.remove('active'));
  slides[i].classList.add('active');
}

document.querySelector('.next').onclick=()=>{
  index=(index+1)%slides.length;
  showSlide(index);
};

document.querySelector('.prev').onclick=()=>{
  index=(index-1+slides.length)%slides.length;
  showSlide(index);
};

setInterval(()=>{
  index=(index+1)%slides.length;
  showSlide(index);
},4000);
</script>

</body>
</html>