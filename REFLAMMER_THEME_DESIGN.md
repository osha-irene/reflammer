# Reflammer 아보카도 에디션 8 테마 및 디자인 시스템 분석

| 항목 | 내용 |
|---|---|
| 분석 기준 | 2026-12-29, Reflammer 저장소 커밋 `c818455` |
| 대상 | 약 7명, 최대 10명이 참여하는 비영리 해리 포터 세계관 자캐 커뮤니티 |
| 확인 방법 | 테마 디렉터리, PHP 실행 경로, 관리자 폼, CSS, 설치 SQL과 개발 문서 대조 |
| 검증 한계 | 운영 DB의 활성 프리셋, 실제 저장값, 브라우저 렌더링은 미확인 |
| 경로 기준 | 본문의 소스 경로는 저장소 루트의 `AvocadoEdition/` 기준. 문서 링크는 저장소 루트 기준 |

## 1. 핵심 결론

**Reflammer의 기존 화면을 유지하려면 `default` 골격을 출발점으로 삼는 것이 좋다.** 루트 파일에 이미 금장 메뉴, 배경 그라데이션, Wiki 링크가 들어 있다. 색상과 로고는 관리자 디자인 프리셋으로 관리하고, HTML 구조를 바꿔야 하는 화면만 부분 테마로 교체할 수 있다.

| 구성 요소 | 담당 범위 | 예시 |
|---|---|---|
| 디자인 프리셋 | 사이트·세계관·문서의 디자인 값 | 버튼 색, 배경, 로고 |
| 테마 폴더 | 지정한 화면이나 스킨의 파일 | 메뉴 HTML, 캐릭터 프로필 |
| 테마 프리셋 | 디자인 저장본과 슬롯별 테마, 폰트, BGM의 조합 | 본편용 설정 한 벌 |
| 시기 | 현재 구간에 사용할 테마 프리셋 지정 | 리뉴얼, AU, 이벤트 |

`default`라는 이름은 세 곳에서 쓰인다. **슬롯의 `default`**는 루트 파일을 뜻한다. **테마 프리셋 #1**은 시스템의 마지막 기본 선택지다. **디자인 프리셋 #1**은 각 디자인 유형의 기본 저장본이다. 이 세 설정은 독립적이다. 예를 들어 슬롯을 모두 `default`로 두고 사이트 색상만 다른 디자인 저장본으로 바꿀 수 있다.

## 2. 테마 폴더와 지원 슬롯

### 2.1 저장소 구조

```text
AvocadoEdition/
├── head.php, head.sub.php, tail.php, tail.sub.php
├── index.php, main.php, intro.php, enter.php, menu.php, warning.php
├── css/, member/, shop/, inventory/, world/, skin/, ...
└── theme/
    ├── basic/
    │   ├── head.php, head.sub.php, tail.php, tail.sub.php
    │   ├── index.php, main.php, enter.php, group.php, _common.php
    │   ├── css/, extend/, couple/, member/, shop/, inventory/
    │   ├── skin/board/basic/
    │   ├── skin/content/basic/
    │   ├── skin/outlogin/{basic,shop_basic,shop_side}/
    │   └── readme.txt, screenshot.png
    └── timeline/
        ├── main.php, menu.php
        ├── css/menu.css
        └── member/skin/
            ├── viewer.skin.php
            ├── member.css
            └── img/ui/
```

실제 폴더는 `basic`과 `timeline` 두 개다. `theme/default/`는 필요 없다. 두 테마 모두 `override_slots.php`가 없어 파일 시스템을 스캔해 지원 슬롯을 판정한다.

### 2.2 전체 슬롯 표

[THEME_SLOT_MAP](AvocadoEdition/extend/01_theme.lib.php#L34)에 등록된 24개 슬롯이다. **○는 관리자 자동 감지**, △는 경로가 감지되지만 아래 호환성 문제가 있는 경우, —는 해당 경로가 없는 경우다. `default`는 모든 행에서 선택 가능하다.

| 유형 | 슬롯 | 대상 경로 | basic | timeline |
|---|---|---|:---:|:---:|
| file | `head` | `head.php` | △ | — |
| file | `tail` | `tail.php` | △ | — |
| file | `head_sub` | `head.sub.php` | △ | — |
| file | `tail_sub` | `tail.sub.php` | △ | — |
| file | `menu` | `menu.php` | — | ○ |
| file | `index` | `index.php` | △ | — |
| file | `intro` | `intro.php` | — | — |
| file | `main` | `main.php` | △ | ○ |
| file | `enter` | `enter.php` | △ | — |
| file | `warning` | `warning.php` | — | — |
| file | `bbs_login` | `bbs/login.php` | — | — |
| dir | `mypage` | `mypage/` | — | — |
| dir | `member` | `member/` | △ | ○ |
| dir | `shop` | `shop/` | △ | — |
| dir | `inventory` | `inventory/` | △ | — |
| dir | `world` | `world/` | — | — |
| skin | `skin_board_mmb` | `skin/board/mmb/` | — | — |
| skin | `skin_board_basic` | `skin/board/basic/` | ○ | — |
| skin | `skin_board_qna` | `skin/board/qna/` | — | — |
| skin | `skin_board_calculate` | `skin/board/calculate/` | — | — |
| skin | `skin_outlogin_basic` | `skin/outlogin/basic/` | ○ | — |
| skin | `skin_world_basic` | `skin/world/basic/` | — | — |
| skin | `skin_content_basic` | `skin/content/basic/` | ○ | — |
| skin | `skin_timeline_basic` | `skin/timeline/basic/` | — | — |

| 테마 | file | dir | skin | 합계 |
|---|---:|---:|---:|---:|
| default | 11 | 5 | 8 | 24 |
| basic | 7 | 3 | 3 | 13 |
| timeline | 2 | 1 | 0 | 3 |

`head`, `tail`, `head_sub`, `tail_sub`는 관리자에서 `frame` 그룹 하나로 묶인다. 네 슬롯을 모두 지원하는 테마만 선택할 수 있다.

### 2.3 basic의 호환성

- [basic 헤더](AvocadoEdition/theme/basic/head.sub.php#L66)는 `G5_THEME_CSS_URL`과 `data/css/_design.config.css`를 사용한다. [common.php](AvocadoEdition/common.php#L681)는 구형 `cf_theme` 설정에 따라 이 상수를 정의한다. 슬롯 선택만으로 상수 정의와 현재 디자인 변수 로딩이 보장되지 않는다.
- [basic의 head.php](AvocadoEdition/theme/basic/head.php)는 메뉴를 직접 구성한다. 루트 헤더의 `menu.php` 호출을 전제로 한 슬롯 조합이 동일하게 동작한다고 가정하면 안 된다.
- 다음 경로 차이 때문에 관리자 선택 후에도 코어가 루트 스킨을 사용할 수 있다.

| 화면 | 코어가 테마 안에서 찾는 경로 | basic에 있는 경로 |
|---|---|---|
| 멤버 목록 | `member/skin/list.skin.php` | `member/list.skin.php` |
| 캐릭터 프로필 | `member/skin/viewer.skin.php` | `member/viewer.skin.php` |
| 상점 | `shop/skin/shop.skin.php` | `shop/shop.skin.php` |
| 인벤토리 | `inventory/skin/list.skin.php` | `inventory/list.skin.php` |

### 2.4 timeline의 실제 효과

- [main.php](AvocadoEdition/theme/timeline/main.php)는 메인 진입 시 `/timeline/`으로 이동시킨다.
- [menu.php](AvocadoEdition/theme/timeline/menu.php)는 별도 아이콘 메뉴를 출력한다. 루트 메뉴의 Wiki 등 전용 링크는 자동으로 이어지지 않는다.
- [viewer.skin.php](AvocadoEdition/theme/timeline/member/skin/viewer.skin.php)는 캐릭터 프로필을 교체한다. 목록 파일이 없어 목록은 루트에 남는다. 프로필 정보·가방·관계·확장 탭·도구 출력 구조를 유지한다.
- 프로필은 전용 폰트, 이미지와 `--bg-overlay`, `--title-color` 등의 자체 변수를 사용한다. 사이트 프리셋 색상과 완전히 동기화되지 않는다.
- 타임라인 게시물의 `skin_timeline_basic` 스킨은 포함하지 않는다.

## 3. 관리자에서 설정할 수 있는 항목

### 3.1 사이트 디자인

관리자 **시기/디자인 관리 → 페이지 디자인 설정 → 사이트**에서 편집한다. [사이트 디자인 폼](AvocadoEdition/adm/design_form.php)의 항목을 내부 키와 함께 정리했다.

| 영역 | 설정 | 내부 키 |
|---|---|---|
| 화면 | 헤더·푸터 표시, PC·모바일 로고 | `use_header`, `logo`, `m_logo` |
| 배경 | PC·모바일 본문 및 헤더 이미지, 색, 반복, 위치, 크기, 고정 | `background`, `header_background`, `m_background`, `m_header_background` |
| 메뉴 | 좌측·상단 위치, 너비, 높이, PC·모바일 배경, 글자색·크기 | `menu_pos`, `menu_width`, `menu_height`, `menu_background`, `m_menu_background`, `menu_text` |
| 버튼 | 기본·강조·기타 버튼 각각의 평상시 및 Hover 글자색·배경색·테두리색 | `btn_default`, `btn_point`, `btn_etc` |
| 테이블 | 전체, 목록과 양식의 제목·내용별 배경, 글자색, 테두리 색·종류·굵기·방향 | `board_table`, `list_header`, `list_body`, `form_header`, `form_body` |
| 로드 게시판 | 전체 배경, 공지, 접속자, 목록, 로그 박스, 이미지, 댓글 영역과 개별 댓글 | `mmb_contain_bak`, `mmb_notice`, `mmb_counter`, `mmb_list`, `mmb_list_item`, `mmb_log`, `mmb_reply`, `mmb_reply_item` |
| 로드 게시판 텍스트 | 작성자, 원글 작성자, 날짜, 외부 링크, 멤버 호출, 로그 링크, 해시태그 | `mmb_name`, `mmb_owner_name`, `mmb_datetime`, `mmb_link`, `mmb_call`, `mmb_log_ank`, `mmb_hash` |
| 액션·아이템 | 액션 박스, 아이템 목록 박스, 아이템 팝업 | `log_action_box`, `inventory_item_box`, `inventory_item_popup` |
| 기타 | 기본색, 전경색, 강조색, 입력폼, 공용 박스, 이퀄라이저, 하위 메뉴 | `color_default`, `color_bak`, `color_point`, `input_bak`, `box_style`, `equalizer`, `sub_menu` |

### 3.2 세계관·문서 디자인

| 화면 | 지원 범위 |
|---|---|
| [세계관](AvocadoEdition/adm/world_design_form.php) | 메뉴 상하좌우 위치, 본문 안팎 배치, 서브메뉴 펼침, 너비, 배경, 테두리, 정렬, 패딩·마진, 메뉴 항목의 이미지·글자색·크기, 본문과 페이지 배경 |
| [문서](AvocadoEdition/adm/content_design_form.php) | 본문 배경색·이미지, 글자색, 테두리, 패딩, 상하단 장식 이미지와 정렬, 페이지 배경 |

개별 세계관·문서에 지정된 `wo_skin` 또는 `co_skin`이 우선한다. 비어 있으면 활성 테마 프리셋의 선택값을 해석한다. 스킨을 선택해도 별도 디자인 CSS가 등록되므로 실제 반영 범위는 스킨 마크업에 따라 달라진다. [세계관 실행 경로](AvocadoEdition/world/index.php#L40)와 [문서 실행 경로](AvocadoEdition/bbs/content.php#L63) 참고.

### 3.3 저장과 적용

디자인 저장본은 생성·복제·이름 변경·삭제, JSON 내보내기·가져오기, 미리보기를 지원한다. 편집 중인 저장본과 현재 활성 테마 프리셋이 참조하는 저장본을 구분해야 한다.

1. 페이지 디자인 설정에서 사이트·세계관·문서 저장본을 편집한다.
2. [테마 프리셋 편집](AvocadoEdition/adm/theme_preset_form.php)에서 저장본 또는 지원 스킨, 슬롯별 테마, 전체 폰트, BGM 영상·재생목록과 볼륨을 지정한다.
3. 관리자 미리보기로 확인하고 [시기 관리](AvocadoEdition/adm/config_time.php)에서 해당 시기에 연결하거나 글로벌 기본 프리셋으로 지정한다.

## 4. CSS 변수와 공용 스타일

### 4.1 일반 사용자 화면의 로딩 순서

[루트 head.sub.php](AvocadoEdition/head.sub.php#L88)를 사용하는 화면 기준이다. 관리자 화면은 별도의 관리자 CSS를 사용하며 독립 엔터 화면은 `emit_enter_head_css()`를 사용한다.

| 순서 | 파일 또는 출력 | 담당 범위 |
|---|---|---|
| 1 | [css/default.css](AvocadoEdition/css/default.css) | 초기화와 HTML 요소의 기본 스타일 |
| 2 | [css/root.php](AvocadoEdition/css/root.php) → 인라인 `<style id="d-root">` | 활성 디자인 ID의 DB 값을 CSS 변수와 레이아웃 규칙으로 출력 |
| 3 | [css/_design.config.css](AvocadoEdition/css/_design.config.css) | 변수를 버튼, 폼, 박스, 테이블 등의 실제 속성에 연결 |
| 4 | [css/preset.css](AvocadoEdition/css/preset.css) | 공용 컴포넌트 크기, 여백, 배치 |
| 5 | [css/style.css](AvocadoEdition/css/style.css) | 사이트 레이아웃, 반응형 규칙, Reflammer 전용 스타일 |

이외에도 페이지·스킨·모듈 CSS와 추가 폰트 및 관리자 입력 스타일이 적용될 수 있다. 최종값은 로드 순서, 선택자 우선순위, `!important`의 영향을 받는다.

### 4.2 DB 값의 변환 규칙

- `pd_id`로 디자인 설정 행을 조회해 `cs_value`를 `--d-{cs_name}`으로 출력한다.
- `cs_etc_1`부터 `cs_etc_10`까지는 각각 `--d-{cs_name}-1`부터 `-10`에 대응한다. 번호의 의미는 항목별로 다르다.
- 이미지 URL과 테두리 방향에는 `--d-background-img`, `--d-form_header-side-top` 같은 파생 변수가 생긴다.
- 빈 값은 보통 출력하지 않아 CSS의 `var()` 대체값이 적용된다. PC·모바일 로고는 [get_logo()](AvocadoEdition/extend/community.config.php#L121)가 별도로 조회하며 값이 없으면 디자인 #1을 확인한다.

| 변수 예시 | 용도 |
|---|---|
| `--d-color_default`, `--d-color_point`, `--d-color_bak` | 기본 글자색, 강조색, 전경색 |
| `--d-background-1`부터 `-5` | 배경색, 반복, 위치, 크기, 고정 방식 |
| `--d-background-body-image` | 실제 본문 배경 이미지 조합 |
| `--d-btn_point`, `--d-btn_point-1`, `--d-btn_point-2` | 강조 버튼의 글자색, 배경색, 테두리색 |
| `--d-btn_point-3`부터 `-5` | 강조 버튼 Hover 상태의 같은 세 가지 색상 |

실제 공용 CSS의 사용 예시는 다음과 같다.

```css
.ui-btn.point {
    color: var(--d-btn_point, inherit);
    background: var(--d-btn_point-1, transparent);
    border-color: var(--d-btn_point-2, transparent);
}
```

`css/root.php`는 좌측 고정 사이드바와 상단 메뉴에 따라 `#header`, `#body`, `#logo`의 레이아웃도 생성한다. 미지정 시 좌측 메뉴 너비는 200px, 상단 메뉴 높이는 60px이다. `use_header=N`이면 헤더·푸터를 숨기고 본문 여백을 제거한다.

세계관은 `css/world.preset.css`, `css/world_root.php`의 `--w-*` 변수, `css/world_design.php`를 사용한다. 일반 문서는 `css/content_design.php`와 `lib/content.lib.php`로 CSS 및 장식 이미지를 처리한다.

### 4.3 재사용할 공용 컴포넌트

| 용도 | 기존 클래스와 기본 구조 |
|---|---|
| 버튼 | `.ui-btn` 높이 28px, 좌우 여백 15px. `.point`, `.etc`로 색상 구분 |
| 크기와 상태 | `.ui-btn.small` 높이 25px, 글자 12px. `.full`, `.admin`, `.disable` 지원 |
| 아이콘 버튼 | `.ui-btn.ico`, `.ui-btn.ico.default`는 28×28px |
| 박스·양식·목록 | `.theme-box`, `.theme-form`, `.theme-list`, `.frm_info`, `.no-data` |
| 글자·간격 | `.txt-default`, `.txt-point`, `hr.line`, `hr.padding`, `hr.padding.small` |
| 아이템·액션 | `.log-action-box`, `.item-box`, `#inven_popup_viewer` |

예를 들어 새 기능의 확인·취소 버튼은 다음처럼 구성하면 공용 색상을 따른다.

```html
<div class="theme-box">
    <p class="txt-point">아이템 사용</p>
    <button type="button" class="ui-btn">취소</button>
    <button type="button" class="ui-btn point">확인</button>
</div>
```

## 5. 슬롯 매핑과 폴백

### 5.1 활성 프리셋 선택

[설치 SQL](AvocadoEdition/install/gnuboard5.sql#L646) 기준 테이블 이름이다. 접두사는 설치 환경에 따라 달라질 수 있다.

| 테이블 | 주요 데이터 |
|---|---|
| `avo_theme_preset` | `pr_id`, `pr_name`, `pr_order`, `pr_design`, `pr_world_design`, `pr_content_design`, `pr_font_family`, `pr_bgm_type`, `pr_bgm_id`, `pr_bgm_volume` |
| `avo_theme_preset_slot` | `pr_id`별로 `ps_slot`과 `ps_theme` 연결 |
| `avo_design_preset`, `avo_world_preset`, `avo_content_preset` | 사이트·세계관·문서별 디자인 저장본 |
| `avo_character_time` | 시기별 `ti_preset_id` |

[get_active_preset_id()](AvocadoEdition/extend/01_theme.lib.php#L160)는 다음 순서로 유효한 프리셋을 찾는다.

1. 관리자의 `?preset=N` 미리보기
2. 현재 시기의 `ti_preset_id`
3. 글로벌 설정 `cf_preset_id`
4. 시스템 기본 `pr_id=1`

선택된 프리셋에 특정 슬롯 매핑이 없으면 그 슬롯은 곧바로 `default`가 된다. **다른 프리셋의 같은 슬롯을 따라가며 상속하지 않는다.** 예를 들어 이벤트 프리셋에서 메뉴 매핑을 생략하면 글로벌 프리셋의 `timeline` 메뉴 대신 루트 메뉴가 나온다.

### 5.2 선택 가능한 테마와 저장 검증

[theme_supported_slots()](AvocadoEdition/extend/01_theme.lib.php#L616)는 `override_slots.php`가 배열을 반환하면 등록 슬롯과의 교집합을 사용한다. `*` 또는 `all`은 전체 허용이다. 유효한 배열이 없으면 file은 파일, dir과 skin은 디렉터리 존재 여부를 확인한다.

관리자의 한 번에 모두 적용 기능은 각 선택 목록에 해당 테마가 있을 때만 값을 바꾼다. [저장 처리](AvocadoEdition/adm/theme_preset_form_update.php#L99)에서 테마명과 실제 대상 경로를 다시 검사해 유효하지 않으면 `default`로 저장한다. 선언만으로 없는 파일이 생성되지는 않는다.

### 5.3 요청 시 파일 선택

| 구분 | 실행 경로와 폴백 |
|---|---|
| 직접 요청 | [common.php 마지막](AvocadoEdition/common.php#L826)에서 `theme_dispatch_override()`가 file·dir 슬롯과 요청 상대경로를 대조한다. 테마에 파일이 있으면 실행 후 종료하고 없으면 원래 요청을 계속한다. |
| 포함되는 페이지 | `theme_include()`가 동일 상대경로의 테마 파일을 찾는다. 루트 헤더와 메뉴, 모바일 인덱스에서 포함하는 메인 등이 이 방식을 사용한다. |
| 영역 하위 파일 | `theme_dir_file()`이 파일별로 확인한다. 예를 들어 [프로필](AvocadoEdition/member/viewer.php#L237)은 테마 파일을, [목록](AvocadoEdition/member/index.php#L110)은 루트 파일을 사용할 수 있다. |
| 스킨 | [get_skin_path()](AvocadoEdition/lib/common.lib.php#L2943)와 `theme_skin_dir()`이 디렉터리를 선택한다. 테마 디렉터리가 없으면 기본 경로를 쓴다. 선택된 디렉터리 내부에서 누락된 파일의 자동 보완은 보장되지 않는다. |
| CSS·이미지 | `theme_css_link_tag()`, `theme_asset_url()`, `theme_asset_link_tag()`를 호출한 곳은 테마 자산을 먼저 찾고 없으면 루트 경로를 쓴다. 루트 헤더가 직접 로드하는 CSS는 테마 폴더에 동명 파일만 둬도 자동 교체되지 않는다. |

일부 문서는 디스패처 실행 위치를 `extend/zz_theme_dispatch.php`로 안내하지만 현재 그 파일은 비어 있으며 실제 호출은 `common.php`에서 이뤄진다.

### 5.4 디자인 설정의 기본값과 사용 중지

- 디자인 선택값이 비었거나 `default`이면 [get_active_design()](AvocadoEdition/extend/01_theme.lib.php#L274)은 기본 디자인 ID 1을 사용한다. `skin:이름`도 숫자 디자인 ID를 조회할 때는 1로 해석한다.
- 사이트 디자인 `none`은 `_design.config.css` 링크를 생략한다. 루트 헤더에서 인라인 변수 생성은 계속될 수 있으며 `css/root.php`가 ID 1로 돌아간다.
- 커뮤니티 설정의 **디자인 관리 사용하지 않음**(`cf_7`)은 루트 일반 화면에서 인라인 디자인 변수와 `_design.config.css`를 모두 생략한다. `preset.css`와 `style.css`는 계속 로드된다.

## 6. Reflammer에서 관리자 설정과 실제 화면이 다를 수 있는 지점

### PC 금장 메뉴

[css/style.css](AvocadoEdition/css/style.css#L239)의 1025px 이상 규칙은 헤더를 왼쪽에서 60px 띄우고 `#gnb`에 `background-image: none !important`를 적용한다. 안쪽 목록은 `img/menu_small.png`를 테두리로 쓰며 세로 방향, 간격 14px로 구성된다. 링크에는 금색 `#ffd84d`, 20px, 굵기 600, 이탤릭, 전용 글꼴과 그림자가 지정된다.

메뉴 배경·폰트·글자색이 관리자 설정과 다르면 이 규칙을 먼저 확인한다. 상단 메뉴로 바꾸는 경우에도 PC 목록이 계속 세로로 놓일 수 있다.

### 본문 배경

[css/root.php](AvocadoEdition/css/root.php#L113)는 색만 지정하고 이미지가 없으면 배경 이미지를 끈다. 그 외에는 지정 이미지 또는 기본 `img/bg.jpg`에 어두운 그라데이션을 겹친다. 원본보다 어둡게 보일 수 있다.

### 메뉴 링크와 메인 콘텐츠

[화면 설정](AvocadoEdition/adm/viewer_form.php)에서 `site_menu`와 `site_main`을 편집한다.

- [루트 메뉴](AvocadoEdition/menu.php)는 테마 메뉴를 먼저 확인한 뒤 모바일·일반 메뉴 HTML 설정을 확인한다. 그다음 `site_menu`에서 링크를 추출해 기존 프레임 안에 넣는다. 링크가 없으면 Notice, World, Members, Applicants, Test, Timeline, Shop, My Page, Wiki를 출력한다.
- Wiki는 `/module/reflammer_wiki/index.php`로 연결된다. 메뉴 교체 시 별도로 유지할지 확인한다.
- [루트 메인](AvocadoEdition/main.php)은 `site_main`에 내용이 있으면 이를 출력하고, 비어 있으면 기본 비주얼·공지·로그인·배너 구성을 쓴다.

## 7. 기존 소스 수정 없이 가능한 범위와 권장 순서

| 방법 | 변경 가능한 범위 | 한계 |
|---|---|---|
| 관리자 기본 설정 | 팔레트, 로고, PC·모바일 배경, 버튼 상태색, 입력폼, 표, 로드 게시판, 아이템 박스, 세계관·문서 장식, 폰트, BGM, 시기 전환 | 고정 CSS와 개별 스킨의 영향이 있다. |
| 관리자 화면 설정 | 메뉴 링크와 메인 콘텐츠 | 선택한 테마가 해당 콘텐츠를 읽어야 한다. |
| [커뮤니티 설정](AvocadoEdition/adm/community_form.php#L289)의 추가 script, css 및 추가 폰트 | 웹폰트, 버튼 반경·높이·여백, 아이콘 크기, 그림자, 반투명, Hover 효과, 반응형 보정 | CSS 작성이 필요하다. 전역 설정이므로 시기별 자동 교체를 전제하지 않는다. |
| 새 부분 테마 파일 추가 | 메인, 메뉴, 진입 화면, 로그인, 캐릭터 카드·프로필, 상점·인벤토리, 마이페이지, 등록된 게시판 스킨 등의 HTML 구조 변경 | 신규 파일 제작과 배포가 필요하다. 코어를 보존할 수 있다. |
| 독립 모듈·지원 훅 | 새로운 기능과 데이터 처리, 모듈 전용 UI | 사이트 슬롯의 적용 범위와 별도로 확인해야 한다. |

관리자·플러그인·설치 경로 등은 디스패처에서 제외된다. 일반 회원 `skin/member/basic`, 일부 일정 스킨, 배너·최신글, 커플 영역, 모듈 화면은 등록된 독립 슬롯이 없다. 캐릭터 멤버란의 `member` 슬롯과 일반 회원 스킨을 구분한다.

### 향후 부분 테마 구성 예시

아래는 제안이며 현재 저장소에 `theme/reflammer/`가 존재하지 않는다. 프레임을 `default`로 유지하고 필요한 영역만 단계적으로 추가할 수 있다.

```text
theme/reflammer/
├── override_slots.php
├── menu.php
├── main.php
├── css/menu.css
├── css/main.css
└── member/skin/
    ├── viewer.skin.php
    └── member.css
```

```php
<?php
return array('menu', 'main', 'member');
```

새 테마가 전용 CSS를 직접 연결하도록 구성한다. 프로필을 교체할 때는 `$viewer_info`, `$viewer_bag`, `$viewer_relation`, `$viewer_extra_tabs`, `$viewer_tools` 출력도 유지한다.

### 후속 디자인 및 개발 시 기준

1. [저장소 지침](AGENTS.md)에 따라 기존 기능, 훅, 테마, CSS 변수와 공용 클래스를 먼저 확인한다.
2. 버튼은 둥근 직사각형과 작은 정사각형 아이콘 형태를 활용하고 색상은 공용 테마를 따른다. 공용 스타일로 해결되지 않는 부분만 해당 모듈 범위로 제한한다.
3. 사이트 전체 전역 초기화와 글꼴·색상 체계의 중복 정의를 피한다. 신규 기능은 `AvocadoEdition/module/`과 지원 훅을 우선 검토한다.
4. 적용 전 관리자 미리보기에서 PC·모바일 메뉴, Wiki 링크, 멤버 목록·프로필, 모듈 탭, 시기 전환을 확인한다. 이는 권장 검증 절차이며 이번 정적 분석에서 실행한 테스트는 아니다.

## 참고 문서

- [테마 제작자 가이드](AvocadoEdition/docs/theme/AUTHORING.md)
- [테마 개발 가이드](AvocadoEdition/docs/theme/AGENTS.theme.md)
- [관리자 시기·디자인 관리](AvocadoEdition/docs/adm/110-design.md)
- [모듈 개발 가이드](AvocadoEdition/docs/module/AGENTS.md)
- [디자인과 스킨 선택 로직](AvocadoEdition/extend/02_design_choice.lib.php)
