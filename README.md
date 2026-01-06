# K-Theme Child Theme

[![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/touchxe/ktheme_child/releases)
[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue.svg)](https://wordpress.org/)
[![License](https://img.shields.io/badge/license-GPL-green.svg)](https://www.gnu.org/licenses/gpl-3.0.html)

K-Theme Starter의 자식 테마입니다. 부모 테마의 기능을 유지하면서 안전하게 커스터마이징할 수 있습니다.

## 🎯 자식 테마를 사용하는 이유

### 안전한 업데이트
- 부모 테마가 업데이트되어도 커스터마이징 유지
- 부모 테마 파일을 직접 수정하지 않음
- 업데이트 시 덮어씌워질 걱정 없음

### 효율적인 개발
- 필요한 부분만 오버라이드
- 부모 테마의 모든 기능 상속
- 추가 스타일/스크립트만 로드

## 📦 설치 방법

### 전제 조건
**K-Theme Starter 부모 테마**가 먼저 설치되어 있어야 합니다.

### 설치 단계
1. `ktheme_child` 폴더를 `/wp-content/themes/`에 업로드
2. WordPress 관리자 > 외모 > 테마
3. "K-Theme Child" 활성화
4. 완료!

## 🔄 자동 업데이트

이 자식 테마는 GitHub 기반 자동 업데이트를 지원합니다.

- WordPress 관리자에서 자동으로 업데이트 알림 표시
- "지금 업데이트" 버튼으로 간편 업데이트
- Public 리포지토리로 안전하게 배포

## 🎨 커스터마이징

### 스타일 추가/수정

`style.css` 파일에 CSS를 추가하세요:

```css
/* 커스텀 스타일 */
.my-custom-class {
    color: #ff0000;
}

/* 부모 테마 스타일 오버라이드 */
.site-header {
    background-color: #000000;
}
```

### 함수 추가/수정

`functions.php` 파일에 PHP 코드를 추가하세요:

```php
<?php
// 커스텀 기능 추가
add_action('wp_enqueue_scripts', 'my_custom_scripts');
function my_custom_scripts() {
    // 커스텀 JavaScript 추가
    wp_enqueue_script('my-script', get_stylesheet_directory_uri() . '/js/custom.js', array('jquery'), '1.0', true);
}

// 부모 테마 함수 오버라이드 (가능한 경우)
```

### 템플릿 파일 오버라이드

부모 테마의 템플릿을 오버라이드하려면 같은 이름의 파일을 자식 테마에 생성:

```
ktheme_child/
├── front-page.php       # 홈페이지 템플릿 오버라이드
├── header.php           # 헤더 템플릿 오버라이드
├── footer.php           # 푸터 템플릿 오버라이드
└── page-custom.php      # 새 페이지 템플릿
```

### 로고 및 이미지 변경

`images/` 폴더에 이미지를 추가하세요:

```
ktheme_child/images/
├── logo_normal.png      # 일반 로고
└── logo_retina.png      # 레티나 로고
```

## 🛠️ 파일 구조

```
ktheme_child/
├── style.css            # 메인 스타일시트
├── functions.php        # 함수 파일
├── screenshot.jpg       # 테마 스크린샷
├── images/              # 이미지 폴더
│   ├── logo_normal.png
│   └── logo_retina.png
└── README.md            # 이 파일
```

### 추가 가능한 폴더/파일
```
ktheme_child/
├── css/                 # 추가 CSS
├── js/                  # 추가 JavaScript
├── template-parts/      # 템플릿 파트
├── woocommerce/         # WooCommerce 템플릿
└── inc/                 # 추가 PHP 파일
```

## 📋 필수 요구사항

- **K-Theme Starter**: 부모 테마 (필수)
- **WordPress**: 6.0 이상
- **PHP**: 7.4 이상

## 💡 사용 팁

### 1. 부모 테마 스타일 확인
부모 테마의 CSS 클래스를 확인하려면 브라우저 개발자 도구 사용

### 2. 선택적 로딩
필요한 스타일/스크립트만 로드하여 성능 최적화:

```php
function ktheme_child_conditional_scripts() {
    if (is_front_page()) {
        wp_enqueue_style('home-style', get_stylesheet_directory_uri() . '/css/home.css');
    }
}
add_action('wp_enqueue_scripts', 'ktheme_child_conditional_scripts');
```

### 3. 부모 테마 함수 활용
부모 테마의 모든 함수를 자식 테마에서 사용 가능:

```php
// 부모 테마의 함수 사용
if (function_exists('ktheme_get_header_type')) {
    $header_type = ktheme_get_header_type();
}
```

## 📝 변경 로그

### 버전 1.0.0 (2025-01-01)
- 초기 릴리스
- 기본 구조 설정
- 커스텀 로고 추가

## 🔐 라이선스

이 자식 테마는 **GPL v2 이상**으로 제공됩니다.

- 자유롭게 수정 및 배포 가능
- 상업적 사용 가능
- 부모 테마 라이선스와 독립적

## 📞 지원

- **공식 사이트**: https://k-thememarket.co.kr/
- **문서**: https://k-thememarket.co.kr/docs/child-theme/
- **지원 포럼**: https://k-thememarket.co.kr/support/
- **이메일**: support@k-thememarket.co.kr

## 📚 참고 자료

- [WordPress 자식 테마 가이드](https://developer.wordpress.org/themes/advanced-topics/child-themes/)
- [K-Theme 문서](https://k-thememarket.co.kr/docs/)
- [CSS 커스터마이징 가이드](https://k-thememarket.co.kr/docs/css/)

## 📌 추가 정보

- **GitHub**: https://github.com/touchxe/ktheme_child (Public)
- **Template**: K-Theme Starter
- **Author**: K-Theme Development Team

---

Made with ❤️ by K-Theme Development Team
