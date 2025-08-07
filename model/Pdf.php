<?php 
namespace model;
class Pdf{
    private int $id;
    private string $name_pdf;
    private string $content_pdf;
    function __construct(
    int $id,
    string $name_pdf, 
    string $content_pdf = null)
    {
        $this->id = $id;
        $this->name_pdf = $name_pdf;
        $this->content_pdf = $content_pdf;    
    }
  


    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of name_pdf
     */ 
    public function getName_pdf()
    {
        return $this->name_pdf;
    }

    /**
     * Get the value of content_pdf
     */ 
    public function getContent_pdf()
    {
        return $this->content_pdf;
    }
}