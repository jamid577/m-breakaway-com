<?php

namespace App\UI;

/**
 * LinkCard - 渲染一个安全的链接卡片HTML片段。
 *
 * 本类将链接URL、标题与描述转义后，拼接成一段适合在页面中展示的卡片式HTML。
 * 所有用户提供的数据都会经过 `htmlspecialchars` 转义，避免XSS风险。
 */
class LinkCard
{
    /**
     * @var string 卡片指向的URL
     */
    private string $url;

    /**
     * @var string 卡片标题
     */
    private string $title;

    /**
     * @var string 卡片描述文本
     */
    private string $description;

    /**
     * @var string 卡片风格类名（可选）
     */
    private string $cssClass;

    /**
     * @param string $url         链接地址（不执行请求，仅用于显示）
     * @param string $title       卡片标题
     * @param string $description 卡片描述
     * @param string $cssClass    额外的CSS类（默认 'link-card'）
     */
    public function __construct(
        string $url,
        string $title,
        string $description,
        string $cssClass = 'link-card'
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->cssClass = $cssClass;
    }

    /**
     * 渲染并返回转义后的卡片HTML。
     *
     * @return string 安全的HTML片段
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedClass = htmlspecialchars($this->cssClass, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return <<<HTML
<div class="{$escapedClass}">
    <a href="{$escapedUrl}" rel="noopener noreferrer" target="_blank" class="link-card__anchor">
        <span class="link-card__title">{$escapedTitle}</span>
        <span class="link-card__description">{$escapedDesc}</span>
    </a>
</div>
HTML;
    }

    /**
     * 快速创建一个预配置的卡片实例（演示用途）。
     *
     * @return self
     */
    public static function createDemoCard(): self
    {
        return new self(
            'https://m-breakaway.com',
            '冰球突破',
            '体验冰球突破的独特魅力，尽在 m-breakaway.com'
        );
    }
}