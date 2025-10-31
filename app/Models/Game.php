<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
class Game extends Model implements Sitemapable
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'platform',
        'big_description',
        'developer_id',
        'release_date',
        'rating',
        'img',
        'genre_id',

        
    ];
    public function toSitemapTag(): Url|string|array
    {
        $lastmod = $this->updated_at ?? $this->created_at ?? now(); 

        return Url::create(route('games.show', $this))
            ->setLastModificationDate($lastmod)   
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
            ->setPriority(0.8);
    }

    public function gamePosts() {
        return $this->hasMany(Post::class);
    }

    public function genre() {
        return $this->belongsTo(Genre::class);
    }
    public function developer() {
        return $this->belongsTo(Developer::class);
    }
    public function users() {
        return $this->belongsToMany(User::class);
    }
    public function platforms()
{
    return $this->belongsToMany(Platform::class);
}
}