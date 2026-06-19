<?php
/**
 * LinkCard - 渲染链接卡片 HTML 片段
 */

class LinkCard {
    private string $url;
    private string $title;
    private string $description;
    private string $domain;
    private string $keywords;

    /**
     * @param string $url         目标链接
     * @param string $title       卡片标题
     * @param string $description 卡片描述
     * @param string $domain      显示域名
     * @param string $keywords    关键词（以逗号分隔）
     */
    public function __construct(
        string $url,
        string $title,
        string $description = '',
        string $domain = '',
        string $keywords = ''
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->domain = $domain ?: parse_url($url, PHP_URL_HOST) ?: '';
        $this->keywords = $keywords;
    }

    /**
     * 生成经过 HTML 转义的链接卡片 HTML 片段
     * @return string
     */
    public function render(): string {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDomain = htmlspecialchars($this->domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedKeywords = htmlspecialchars($this->keywords, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $html = '<div class="link-card">' . "\n";
        $html .= '    <a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer" class="link-card-link">' . "\n";
        $html .= '        <div class="link-card-title">' . $escapedTitle . '</div>' . "\n";
        if ($escapedDesc !== '') {
            $html .= '        <div class="link-card-description">' . $escapedDesc . '</div>' . "\n";
        }
        $html .= '        <div class="link-card-domain">' . $escapedDomain . '</div>' . "\n";
        if ($escapedKeywords !== '') {
            $html .= '        <div class="link-card-keywords">关键词：' . $escapedKeywords . '</div>' . "\n";
        }
        $html .= '    </a>' . "\n";
        $html .= '</div>' . "\n";

        return $html;
    }

    /**
     * 使用默认配置生成一个示例卡片（静态工厂）
     * @return self
     */
    public static function createDefault(): self {
        return new self(
            'https://cns-nangong28.com',
            '南宫28',
            '南宫28 官方入口，提供丰富内容与稳定服务',
            '',
            '南宫28, 入口, 服务'
        );
    }
}