<footer class="footer-fijo">
  <nav class="footer-nav">
    <ul class="footer">
      <li>Eureka 2025</li>
      <li>Desarrollo de software</li>
    </ul>
  </nav>
</footer>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Big+Shoulders+Stencil:opsz,wght@10..72,100..900&family=Emblema+One&family=Lexend:wght@100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap');

  body {
    background: white;
    margin: 0;
    font-family: 'Raleway', sans-serif;
  }

  .footer-nav .footer {
    display: flex;
    justify-content: center;
    gap: 2rem;
    list-style: none;
    padding: 1rem;
    margin: 0;
    background-color:#cceeff;
    color:  #333333;
    font-size: 1rem;
    font-family: 'Raleway', sans-serif; 
  }

  .footer-nav .footer li {
    margin: 0;
    padding: 0;
    opacity: 0.8;
    transition: opacity 0.3s ease;
  }

  .footer-nav .footer li:hover {
    opacity: 1;
  }

  .footer-nav {
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 1000;
  }
</style>