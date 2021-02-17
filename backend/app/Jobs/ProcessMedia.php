<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use Spatie\MediaLibrary\Models\Media;
use FFMpeg\FFMpeg;
use FFMpeg\Format\Video\X264;
use File;


class ProcessMedia implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    private $media = '';
    private $info_type = '';
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($media, $info_type)
    {
        $this->media = $media;
        $this->info_type = $info_type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if($this->media){
            foreach($this->media as $key=>$value){
                $filename = $value->file_name;
                if(strstr($value->mime_type, "image") && $value->name == $this->info_type && $value->size > 61440){
                    $image_path = storage_path('app/public/'.$value->id.'/'.$filename);

                    if ($value->mime_type == 'image/jpeg') $image = imagecreatefromjpeg($image_path);
                    elseif ($value->mime_type == 'image/jpg') $image = imagecreatefromjpeg($image_path);
                    elseif ($value->mime_type == 'image/gif') $image = imagecreatefromgif($image_path);
                    elseif ($value->mime_type == 'image/png') $image = imagecreatefrompng($image_path);
                    $percent = (61440 / $value->size) * 100;
                    imagejpeg($image, $image_path, $percent); //compress image here
                    $image_size = File::size($image_path); //after compressing image
                    Media::find($value->id)->update(["size" => $image_size, "mime_type"=>$value->mime_type]);
                }
                elseif(strstr($value->mime_type, "video") && !strstr($value->mime_type, "mp4") ){
                    [$output_file_name,$ext] = explode('.',$value->file_name);
                    $output_file_name .= ".mp4";
                    Media::find($value->id)->update(["file_name" => $output_file_name]);
                }
            }
        }
    }

}
