<x-app>
    <div class="hero">
        <div class="carousel">
            <button class="prev">←</button>
            <div class="carousel-track-container">
                <ul class="carousel-track">
                    @foreach($games->take(5) as $index => $game) 
                        <li class="first-five">
                        <img src="{{ asset("storage/$game->img") }}" alt="{{ $game->title }}">
                        <div class="hero__item-description">
                                <h1>{{ $game->title }}</h1>
                                <p>{{ $game->description }}</p>
                                @auth
                                <button>Save 
                                    <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 6.2C5 5.07989 5 4.51984 5.21799 4.09202C5.40973 3.71569 5.71569 3.40973 6.09202 3.21799C6.51984 3 7.07989 3 8.2 3H15.8C16.9201 3 17.4802 3 17.908 3.21799C18.2843 3.40973 18.5903 3.71569 18.782 4.09202C19 4.51984 19 5.07989 19 6.2V21L12 16L5 21V6.2Z" stroke="#000000" stroke-width="2" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                @endauth
                                @guest
                                <p><a href="{{ route('login') }}" class="btn">Login to save</a></p>
                                @endguest
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <button class="next">→</button>
        </div>
    </div>

    <div class="popular-container">
        <h2>Popular Games this month</h2>
        <svg fill=""  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 330 330">
<path fill="" id="XMLID_30_" d="M154.394,325.606C157.322,328.535,161.161,330,165,330s7.678-1.465,10.607-4.394l75-75
    c5.858-5.857,5.858-15.355,0-21.213c-5.858-5.857-15.356-5.857-21.213,0L180,278.787V15c0-8.284-6.716-15-15-15
    c-8.284,0-15,6.716-15,15v263.787l-49.394-49.394c-5.858-5.857-15.355-5.857-21.213,0c-5.858,5.857-5.858,15.355,0,21.213
    L154.394,325.606z"/>
</svg>
        <div class="popular-games">
            <ul>
            @foreach($games as $game)
                <li class="popular-game">
                <img src="{{ asset("storage/$game->img") }}" alt="{{ $game->title }}">
                   
                    
                   
                </li>
            @endforeach  
         </ul>
        </div>

        
    </div>
    <div id="about-us" class="about-container">
        <div class="about__content">
            
             <div class="about__description flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0 md:space-x-4">
                <div class="about__info">
                      <h2>Our story</h2>
                <p class="text-base md:text-lg lg:text-xl leading-relaxed">
                    We’re a passionate team of gamers based in Ghent, dedicated to building a vibrant community where gamers can connect, share, and grow together.
                    Our platform is a hub for players to post what they love about their favorite games, share tips and tricks, and help each other tackle challenges. <br> <br>
                    Whether you’re a casual player or a hardcore enthusiast, you’ll find a supportive space to exchange ideas, discover hidden game secrets, and celebrate the joy of gaming. 
                    Inspired by our love for games, we aim to foster a sense of belonging where every gamer feels welcome. Let’s level up together!
                </p>
                </div>
              
                <div class="player">
                <dotlottie-player
    src="https://lottie.host/fecaddd3-dc1f-4fee-b572-9ddb526b6093/O7JXDtbFO1.lottie"
    background="white"
    speed="1"
    style="width: 400px; height: 410px; border-radius: 1rem; overflow: hidden;"
    loop
    autoplay>
</dotlottie-player>
                </div>
                
             </div>
        </div>
           
        </div>
</x-app>
 