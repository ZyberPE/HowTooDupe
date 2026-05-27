<?php

declare(strict_types=1);

namespace HowTooDupe;

use jojoe77777\FormAPI\SimpleForm;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase{

    public function onEnable() : void{
        @mkdir($this->getDataFolder());

        $this->saveDefaultConfig();

        $this->getLogger()->info("HowTooDupe Enabled!");
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{

        if(strtolower($command->getName()) === "howtoodupe"){

            if(!$sender instanceof Player){
                $sender->sendMessage("Use this command in-game.");
                return true;
            }

            $this->openDupeForm($sender);

            return true;
        }

        return false;
    }

    public function openDupeForm(Player $player) : void{

        $config = $this->getConfig();

        $title = str_replace("&", "§", $config->get("title"));
        $contentLines = $config->get("lines", []);
        $closeButton = str_replace("&", "§", $config->get("close-button"));
        $closeMessage = str_replace("&", "§", $config->get("close-message"));

        $content = "";

        foreach($contentLines as $line){
            $content .= str_replace("&", "§", $line) . "\n";
        }

        $form = new SimpleForm(function(Player $player, ?int $data) use ($closeMessage) : void{

            if($data === null){
                $player->sendMessage($closeMessage);
                return;
            }

            $player->sendMessage($closeMessage);
        });

        $form->setTitle($title);
        $form->setContent($content);

        $form->addButton($closeButton);

        $player->sendForm($form);
    }
}
