<?php
/*******************************************************************************
 * Copyright (c) Alalfy 2023.
 * This project made with Love by Islam Alalfy
 * https://alalfy.com
 * islam@alalfy.com
 * alalfydev@gmail.com
 ******************************************************************************/

namespace App\Traits;

trait HasImageTrait {
    public function getImageUrlAttribute(){
        return $this->image == null ? asset("assets/img/placeholder.jpg") : asset("/storage/images") . "/" . $this->image ;
    }

    public function getImageNameAttribute(){
        return $this->image;
    }

    public function getImageHtmlAttribute(){
        return <<<End
                  <img width="100" height="100" src="$this->imageUrl" class="img-thumbnail" alt="$this->imageName">
                End;
    }
}
