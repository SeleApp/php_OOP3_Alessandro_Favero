<?php

class Vertebrates
{
	public function __construct()
	{
		$this->printVertebrates();
	}

	protected function printVertebrates()
	{
		echo "Sono un animale Vertebrato\n";
	}
}

class WarmBlooded extends Vertebrates
{
	public function __construct()
	{
		parent::__construct();
		$this->printWarmBlooded();
	}

	protected function printWarmBlooded()
	{
		echo "Sono un animale a Sangue Caldo\n";
	}
}

class Mammals extends WarmBlooded
{
	public function __construct()
	{
		parent::__construct();
		$this->printMammals();
	}

	protected function printMammals()
	{
		echo "Sono un Mammifero\n";
	}
}

class Birds extends WarmBlooded
{
	public function __construct()
	{
		parent::__construct();
		$this->printBirds();
	}

	protected function printBirds()
	{
		echo "Sono un Uccello\n";
	}
}

class ColdBlooded extends Vertebrates
{
	public function __construct()
	{
		parent::__construct();
		$this->printColdBlooded();
	}

	protected function printColdBlooded()
	{
		echo "Sono un animale a Sangue Freddo\n";
	}
}

class Fish extends ColdBlooded
{
	public function __construct()
	{
		parent::__construct();
		$this->printFish();
	}

	protected function printFish()
	{
		echo "Splash!\n";
	}
}

class Reptiles extends ColdBlooded
{
	public function __construct()
	{
		parent::__construct();
		$this->printReptiles();
	}

	protected function printReptiles()
	{
		echo "Sono un Rettile\n";
	}
}

class Amphibians extends ColdBlooded
{
	public function __construct()
	{
		parent::__construct();
		$this->printAmphibians();
	}

	protected function printAmphibians()
	{
		echo "Sono un Anfibio\n";
	}
}

$magikarp = new Fish();
