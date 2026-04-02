<section class="hero">
  <figure class="image">
    <img src="<?php echo(base_url('assets/images/destaque-home.jpg')); ?>" alt="Daniel Andrade Advocacia">
  </figure>
</section>

<section class="" id="">
  <div class="container">
    <div class="columns">
  <!-- Vertical Navigation Sidebar -->
  <div class="column is-one-quarter">
    <aside class="menu">
      <!-- ... menu content as above ... -->
      <ul class="menu-list">
        <li><a class="is-active" onclick="showTab('tab1')">Tab 1</a></li>
        <li><a onclick="showTab('tab2')">Tab 2</a></li>
      </ul>
    </aside>
  </div>

  <!-- Tab Content Area -->
  <div class="column">
    <div id="tab1-content" class="content">
      <!-- Content for Tab 1 -->
      <p>This is the content for Tab 1.</p>
    </div>
    <div id="tab2-content" class="content" style="display: none;">
      <!-- Content for Tab 2 -->
      <p>This is the content for Tab 2.</p>
    </div>
  </div>
</div>

<script>
  function showTab(tabId) {
    
  }
</script>

  </div>
</section>

<section class="section" id="equipe">
  <div class="container">

    <div class="columns">
      <div class="column has-text-centered">
        <h1 class="title" style="color: ghostwhite;">Equipe</h1><br>
      </div>
    </div>
    <div class="row columns is-centered">
      <div v-for="card in cardData" key="card.id" class="column is-4">
        <div class="card large">
          <div class="card-image">
            <figure class="image is-5by4">
              <!-- <img src="<?php echo(base_url('assets/images/daniel-andrade.jpg')); ?>" alt="Daniel Andrade"> -->
              <img src="https://placehold.co/256x256.png?00eebb&text=Daniel+Andrade" alt="Daniel Andrade">
            </figure>
          </div>
          <div class="card-content">
            <div class="media">
              <div class="media-content">
                <p class="title is-4 no-padding">Daniel Andrade</p>
              </div>
            </div>
            <div class="content">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed pharetra massa sit amet elit iaculis viverra. Aenean tristique est magna. 
            </div>
          </div>
        </div>
      </div>
      <div v-for="card in cardData" key="card.id" class="column is-4">
        <div class="card large">
          <div class="card-image">
            <figure class="image is-5by4">
              <img src="https://placehold.co/256x256.png?00eebb&text=Isa" alt="Isa">
            </figure>
          </div>
          <div class="card-content">
            <div class="media">
              <div class="media-content">
                <p class="title is-4 no-padding">Isa</p>
              </div>
            </div>
            <div class="content">
              Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed pharetra massa sit amet elit iaculis viverra. Aenean tristique est magna. 
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<section class="section" id="avaliacoes">
  <div class="container has-text-centered">
    <h2 class="title">Avaliações</h2>

    <div class="grid">
      <div class="cell">
        <article class="box">
          <figure class="image">
            <img src="https://images.pexels.com/photos/374710/pexels-photo-374710.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260">
          </figure>
          <p class="title">New York</p>
          <p class="subtitle">Fri 27 Nov 2016</p>
          <a class="button">Buy Tickets</a>
        </article>
      </div>
      <div class="cell">
        <article class="box">
          <figure class="image">
            <img src="https://images.pexels.com/photos/374710/pexels-photo-374710.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260">
          </figure>
          <p class="title">New York</p>
          <p class="subtitle">Fri 27 Nov 2016</p>
          <a class="button">Buy Tickets</a>
        </article>
      </div>
      <div class="cell">
        <article class="box">
          <figure class="image">
            <img src="https://images.pexels.com/photos/374710/pexels-photo-374710.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260">
          </figure>
          <p class="title">New York</p>
          <p class="subtitle">Fri 27 Nov 2016</p>
          <a class="button">Buy Tickets</a>
        </article>
      </div>
      <div class="cell">
        <article class="box">
          <figure class="image">
            <img src="https://images.pexels.com/photos/374710/pexels-photo-374710.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260">
          </figure>
          <p class="title">New York</p>
          <p class="subtitle">Fri 27 Nov 2016</p>
          <a class="button">Buy Tickets</a>
        </article>
      </div>
      <div class="cell">
        <article class="box">
          <figure class="image">
            <img src="https://images.pexels.com/photos/374710/pexels-photo-374710.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260">
          </figure>
          <p class="title">New York</p>
          <p class="subtitle">Fri 27 Nov 2016</p>
          <a class="button">Buy Tickets</a>
        </article>
      </div>
    </div>

  </div>
</section>