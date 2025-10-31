<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Genre;
use App\Models\Game;
use Illuminate\Http\Request;      
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

class Post extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = ['title','description','user_id','genre_id','game_id'];
     public function toSitemapTag(): Url|string|array
    {
        $lastmod = $this->updated_at ?? $this->created_at ?? now();

        $url = route('games.show', $this->game) . '#post-' . $this->id;

        return Url::create($url)
            ->setLastModificationDate($lastmod)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            ->setPriority(0.6);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}