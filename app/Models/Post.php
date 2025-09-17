<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    /**
 * Get the user that owns the post.
 */
      protected $fillable = [
        'title',
        'description',
    ];

    protected function description(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => $this->makeDescriptionContent($value),
        );
    }
     /**
     * Write code on Method
     *
     * @return response()
     */
    public function makeDescriptionContent($content)
    {
        $description=$content;
        $dom = new \DomDocument();
        @$dom->loadHtml($description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);    
        $images = $dom->getElementsByTagName('img');

        foreach($images as $k => $img){
            $data = $img->getAttribute('src');
               // Check if image is base64
            if (strpos($data, 'data:image/') === 0) 
            {

            list($type, $data) = explode(';', $data);
            list($type, $data) = explode(',', $data);
            $data = base64_decode($data);

            $image_name= "/uploads/" . time().$k.'.png';
            $path = public_path() . $image_name;

            file_put_contents($path, $data);
           
            
            $img->removeAttribute('src');
            $img->setAttribute('src', $image_name);
            }
        }

        $description = $dom->saveHTML();
        return $description;
    }

}
