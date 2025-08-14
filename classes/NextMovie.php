<?php

declare(strict_types=1);

class NextMovie 
{
    public function __construct(
        private string $title,
        private int $days_until,
        private string $following_production,
        private string $release_date,
        private string $poster_url,
        private string $overview,
    )
    {
        
    }

    public function get_until_message (): string
{
    $days = $this->days_until;

    return match (true){
        $days === 0 => "Today it premieres",
        $days === 1 => "Tomorrow it premieres",
        $days < 7   => "This week it premieres",
        $days < 30  => "This month it premieres",
        default     => "$days days until the premiere",
    };
}

    public static function fetch_and_create_movie($api_url) :NextMovie 
    {
    $result = file_get_contents($api_url);
    $data = json_decode($result, true);

    return new self(
        $data["title"],
        $data["days_until"],
        $data["following_production"] ['title'] ?? "Desconocido",
        $data["release_date"],
        $data["poster_url"],
        $data["overview"],

    );
}

public function get_data()
    {
        return get_object_vars($this);
    }

}
