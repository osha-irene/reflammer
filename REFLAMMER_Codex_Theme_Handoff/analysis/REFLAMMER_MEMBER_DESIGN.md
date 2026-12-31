# Reflammer 멤버 목록과 캐릭터 상세 프로필 디자인 검토

2026년 12월 29일 · 아보카도 에디션 8 · 소스 기준 `77f95d0`

[기존 테마 분석](REFLAMMER_THEME_DESIGN.md)의 후속 문서다. 기존 기능과 HTML을 유지하면서 어디까지 디자인을 바꿀 수 있는지 검토했다. 아래 경로는 `AvocadoEdition/` 기준이며 링크는 해당 코드로 연결된다.

**권장안은 기본 목록과 기본 프로필을 유지하고, 기숙사 4열과 카드 장식을 CSS로 조정하는 것이다.** 등록된 기숙사 문장을 자동으로 불러오거나 반장을 정확히 구분해야 할 때 목록 스킨 또는 기존 확장 훅을 검토한다. 프로필은 캐릭터별 배경이나 정보 항목의 독립 배치가 필요할 때만 별도 스킨을 검토한다.

| 판정 | 의미 |
|---|---|
| 관리자 설정 | 현재 관리자 화면에서 선택하거나 등록할 수 있다. |
| 제한적 CSS | 기존 HTML과 동작을 유지하고 해당 화면의 스타일을 조정한다. 관리자 추가 CSS에 작성하는 경우도 포함한다. |
| 별도 스킨 | 현재 HTML에 없는 정보나 구조가 필요하다. 기존 훅으로 대체 가능한 경우를 따로 표시했다. |
| 운영 확인 | 실제 저장값, 활성 모듈 또는 브라우저 화면을 확인해야 한다. |

## 1. 멤버 목록

### 기숙사 네 칸과 카드 열 수

**관리자 화면의 ‘고정 4열’은 기숙사마다 카드 4장을 한 줄에 놓는 설정이다.** 기숙사 수는 활성 소속 수가 결정한다. 7~10명 규모에서는 PC에 기숙사 4개를 나란히 두고 각 기숙사 안에서 카드를 1열로 쌓는 구성을 권장한다.

아래는 배치 예시다. 실제 화면이나 확정된 인원 배분을 나타내지 않는다.

```text
                     시기 선택
                  NPC 1   NPC 2

   그리핀도르     후플푸프      래번클로      슬리데린
    학생 A         학생 C        학생 E        학생 G
    학생 B         학생 D        학생 F
```

| 항목 | 판정 | 현재 동작과 디자인 범위 |
|---|---|---|
| 기숙사 분류 | 관리자 설정 | 선택 A 명칭인 `cf_side_title`을 기숙사로 설정하고 소속 4개를 등록한다. 캐릭터의 `ch_side`와 시기별 활성 소속을 지정하고 ‘사이드 구분 없이 통합’을 해제한다. |
| 기숙사 순서와 빈 칸 | 운영 확인 | `si_id` 오름차순이다. 2개 이상이면 빈 기숙사도 안내 문구와 함께 표시된다. 1개면 제목 없이 합쳐지고 0개면 분류 없이 출력된다. 분류 중 활성 소속에 속하지 않는 학생은 빠진다. |
| 외부 4열 | 제한적 CSS | 현재 `.memberWrap`과 `.member-box`는 표 형식이며 800px 이하에서 세로로 쌓인다. 균등 4열과 태블릿 2열, 모바일 1열 전환은 일반 목록에만 적용한다. 별도 NPC 영역도 같은 외부 클래스를 쓴다. |
| 내부 카드 | 관리자 설정 | `.ui-thumb-grid`는 자동 채움, 자동 맞춤, 고정 1~20열을 지원한다. 자동 채움은 빈 열을 유지하고 자동 맞춤은 빈 열을 접는다. 간격은 12px이다. |
| 화면별 내부 열 수 | 제한적 CSS | PC 1열, 모바일 2열 등으로 조정할 수 있다. 스킨 내부의 그리드 규칙과 선택자 우선순위를 확인한다. |
| NPC | 관리자 설정 | 승인된 메인 캐릭터와 NPC가 대상이다. 서브 캐릭터는 기본 조회에서 제외된다. NPC는 시기별 활성화가 가능하다. 위·아래는 통합 모드에서도 별도 영역이고, 일반 카드와 섞으려면 통합과 정렬 순서 따름을 함께 선택한다. |
| NPC 예외 | 운영 확인 | 분리와 정렬 순서 따름을 함께 저장하면 위·아래 출력 조건에 모두 맞지 않아 NPC가 사라질 수 있다. 별도 NPC는 소속별로 묶이지 않는다. |
| NPC 외형 | 제한적 CSS | `.ml-npc-section`은 중앙 정렬 Flex이고 카드 폭은 두상 설정 너비에 30px을 더한다. 크기, 배경, 줄바꿈을 따로 조정할 수 있다. |
| 주요 인물 정렬 | 관리자 설정 | 등록순·이름순, 설정에 따라 랭크·클래스·소속순을 조합한다. 기존 클래스가 역할을 나타낼 때만 우선 정렬에 활용한다. 조회 함수의 `ch_order`는 기본 선택지에 없다. |
| 반장 배지·전용 영역 | 별도 스킨 | 기본 목록에 반장 식별값이 출력되지 않는다. 역할 데이터가 있다면 배지는 `member_list_item_extra` 훅으로도 가능하다. 전용 영역은 별도 그룹화가 필요하다. 첫 카드를 강조하면 반장이 없는 기숙사에서 오표시된다. 경험치와 연동되는 랭크의 전용은 피한다. |

**코드 근거**　[소속 명칭](AvocadoEdition/adm/community_form.php#L170) · [시기별 활성 설정](AvocadoEdition/adm/side_list.php#L258) · [목록 설정 63~187행](AvocadoEdition/adm/character_article_list.php#L63) · [그룹화 27~103행](AvocadoEdition/member/index.php#L27) · [조회·정렬 163~266행](AvocadoEdition/extend/character.lib.php#L163) · [외부 배치 47~58행](AvocadoEdition/css/member.css#L47) · [카드와 NPC 14~113행](AvocadoEdition/member/skin/list.skin.php#L14)

### 기숙사 문장과 캐릭터 카드

| 항목 | 판정 | 현재 동작과 디자인 범위 |
|---|---|---|
| 문장 등록 | 관리자 설정 | 사이드 관리에서 GIF·JPG·PNG를 등록한다. 파일은 `data/side/`에 저장되고 `si_img`에 경로가 기록된다. |
| 등록 문장 자동 표시 | 별도 스킨 | 목록 제목은 현재 `si_name`만 출력한다. 기존 `get_side_icon(si_id)`은 문장이 있으면 대체 텍스트가 있는 이미지를, 없으면 빈 문자열을 반환한다. 기숙사명은 그대로 유지할 수 있다. |
| 고정 장식 | 제한적 CSS | 제목 위 장식은 가능하다. 현재 기숙사 ID가 HTML에 없어 순번으로 문장이나 색을 연결하면 활성 기숙사가 바뀔 때 잘못 대응될 수 있다. |
| 두상 비율 | 관리자 설정 | 목록은 `ch_thumb`만 사용한다. 기본 120×160, 3:4이며 폼 입력 범위는 각 40~800px이다. 가로는 자동 열의 최소 너비이고 두 값은 이미지 비율을 정한다. 실제 표시 크기는 카드 폭에 따라 변한다. |
| 이미지 잘림과 미등록 | 제한적 CSS | 현재 `cover`로 채워 가장자리가 잘릴 수 있다. 기준점·전체 맞춤·원형·아치형을 조정할 수 있다. 미등록 시 이미지 태그 없이 링크와 영역만 남아 공통 실루엣을 배경으로 둘 수 있다. |
| 대체 이미지 자동 선택 | 별도 스킨 | 두상 대신 흉상·전신을 선택하거나 로딩 실패 시 대체하려면 별도 출력 또는 오류 처리가 필요하다. |
| 공용 색상·서체 | 관리자 설정 | `.theme-box`의 배경·글자·테두리는 `--d-box_style`, `-1`, `-2`, 모서리는 `-3`~`-6`에 연결된다. 기본 서체는 테마 프리셋에서 지정한다. 다른 화면에도 적용된다. |
| 카드 전용 장식 | 제한적 CSS | `.memberWrap .ui-thumb-item`, `.ui-thumb`, `.ui-profile strong`에만 그림자, 테두리, 이름 서체, 간격을 적용한다. 옛 `.member-list` 규칙은 현재 그리드와 맞지 않는다. |

**코드 근거**　[문장 업로드 15~38행](AvocadoEdition/adm/side_update.php#L15) · [아이콘 함수 32~55행](AvocadoEdition/extend/sideclass.lib.php#L32) · [목록 제목 97~101행](AvocadoEdition/member/skin/list.skin.php#L97) · [공용 박스 244~257행](AvocadoEdition/css/_design.config.css#L244) · [기본 여백 25행](AvocadoEdition/css/preset.css#L25) · [사이트 박스 설정](AvocadoEdition/adm/design_form.php#L1929)

## 2. 캐릭터 상세 프로필

두 스킨은 [같은 조회·권한 처리](AvocadoEdition/member/viewer.php#L4)를 거친다. **timeline은 확장 도구를 지원하지만 기본 프로필의 모든 정보를 동일하게 보여주지는 않는다.** 특히 소지금, 옷장·경험치 버튼, 추가 항목 공개 범위를 확인해야 한다.

| 항목 | default | timeline | 변경 판정 |
|---|---|---|---|
| 레이아웃 | 이미지가 있으면 왼쪽 이미지와 오른쪽 360~480px 정보 패널. 1100px 이하에서 세로 전환 | 전체 화면 전신과 주변 정보 상자, 하단 개폐식 ‘상세 조사 파일’. 500px 이하에서 일부 상자 숨김 | 기존 테마 선택은 관리자 설정, 폭·간격·좌우 반전은 제한적 CSS |
| 두상·흉상·전신 | 목록 두상은 메인 영역에 쓰지 않는다. 전신은 중앙, 흉상은 하단에 겹친다. 둘 다 없으면 이미지 영역 생략 | 전신만 직접 출력한다. 미등록 상태에도 이미지 태그가 생성된다. | 사용·필수·외부 경로·업로드는 관리자 설정, 두상 별도 출력은 별도 스킨 |
| 옷장 | 옷장과 전신 사용 시 해당 시기 착용 이미지로 대체 | 같은 전신 대체 처리 적용 | 관리자 설정 |
| 배경 | 사이트 공용 배경을 활용 | 전용 `img/ui/bg.png`, `profile_back.png`와 자체 변수·폰트 사용 | 공통 배경은 관리자 설정 또는 제한적 CSS, 캐릭터별 자동 적용은 별도 스킨 |
| 인적 사항 | 한마디 `voice`, 이름, `age`·`height`·`gender`, 소속·클래스, 하단 오너명 | 이름·`en_name`·`comment` 등 고정 코드 사용 | 코드 일치는 운영 확인, 합쳐진 나이·키·성별을 각각 카드로 분리하려면 별도 스킨 |
| 소개 | 공개·시기 조건을 통과한 나머지 항목을 등록 순서대로 출력. 파일·URL은 본문 이미지로 처리 | `app`, `pers`, `etc`, `etc_detail` 등을 직접 참조 | 순서와 항목 설정은 관리자 설정, 지정 항목을 다른 탭에 배치하려면 별도 스킨 |
| 스탯 | 보유값·현재값과 배분 포인트를 막대로 표시 | 보유값 기준 3개 이상은 SVG 레이더, 1~2개는 막대 | 막대 장식은 제한적 CSS, 기본 프로필에 레이더 추가는 별도 스킨 |
| 가방 | 확장 내용 → 타이틀 → 인벤토리. 셋 중 하나라도 활성 또는 내용이 있으면 탭 표시 | 타이틀 → 인벤토리 → 확장 내용 | 관리자 설정 및 운영 확인 |
| 소지금 | 인벤토리와 금액이 모두 켜져야 회원 잔액을 갈레온·시클·크넛으로 표시 | 기본 출력 없음 | 기본은 관리자 설정, 독립 위치 또는 timeline 표시는 별도 스킨 |
| 관계 | 공통 관계 스킨과 확장 내용 | 동일 | 카드·열 수는 제한적 CSS, 구조 변경은 관계 스킨만 교체 가능 |
| 도구·확장 탭 | 하단 옷장·모듈 도구·경험치, 상단 확장 탭 | 하단 조사 파일 메뉴에 모듈 도구와 확장 탭. 기본 옷장·경험치 버튼 없음 | 모듈 활성은 운영 확인, 누락 도구 복원은 별도 스킨 |

**코드 근거**　[이미지·항목 설정 209~290행](AvocadoEdition/adm/character_article_list.php#L209) · [의상 대체 150~157행](AvocadoEdition/member/viewer.php#L150) · [기본 프로필 14~298행](AvocadoEdition/member/skin/viewer.skin.php#L14) · [기본 배치 104~189행](AvocadoEdition/css/member.css#L104) · [모바일 455행 이후](AvocadoEdition/css/member.css#L455) · [timeline 프로필 4~302행](AvocadoEdition/theme/timeline/member/skin/viewer.skin.php#L4) · [전용 배경](AvocadoEdition/theme/timeline/member/skin/member.css#L61) · [모바일](AvocadoEdition/theme/timeline/member/skin/member.css#L810)

### 기본 HTML을 유지하는 시안의 기준

| 영역 | 제한적 CSS로 가능한 조정 | 별도 스킨 검토가 필요한 변경 |
|---|---|---|
| `.mv-visual`, `#character_body`, `#character_head` | 이미지 크기, 정렬, 흉상 액자와 중첩 위치 | 사용자별 배경값 연결, 두상 추가, 기숙사 문장 자동 표시 |
| `.mv-main`, `.mv-profile-head`, `.mv-article-body` | 패널 질감, 이름·한마디 서체, 제목 장식 | 개별 인적 사항 분리, 특정 소개를 이미지 쪽으로 이동 |
| `.tab-nav`, `.mv-tab.on`, `.mv-tools` | 책갈피 형태, 선택 강조, 도구 버튼 간격 | 조사 파일 개폐 동작, 기존 정보를 새 탭으로 분리 |
| `.mv-status-box`, `.inventory-list`, `.relation-box` | 막대·카드 색상, 간격, 열 수 | 그래프 생성, 소지금 독립 출력, 관계도 구성 |

캐릭터별 배경은 기존 추가 이미지 항목을 활용할 수 있다. 공개 가능한 항목을 골라 배경에 연결하고 미등록 시 공용 배경을 사용하는 설계라면 새 DB 컬럼 없이도 가능하다. 실제 항목 코드와 공개 범위는 확인이 필요하다.

## 3. 테마 적용과 시기별 전환

**관리자에서 선택하는 멤버란 슬롯은 하나지만, 적용할 파일은 목록과 상세별로 구분된다.** 두 화면에 서로 다른 테마 이름을 동시에 지정할 수는 없다.

| 선택 또는 구성 | 목록 | 상세 | 판정 |
|---|---|---|---|
| `default` | 루트 목록 | 루트 프로필 | 관리자 설정 |
| `timeline` | 루트 목록 | timeline 프로필 | 관리자 설정 |
| `basic` | 루트 폴백 예상 | 루트 폴백 예상 | 운영 확인. 파일이 `member/skin/` 대신 `member/`에 있다. |
| 목록만 담은 부분 테마 | 전용 목록 | 루트 프로필 | 별도 스킨 |
| 상세만 담은 부분 테마 | 루트 목록 | 전용 프로필 | 별도 스킨 |
| 둘 다 담은 부분 테마 | 전용 목록 | 전용 프로필 | 별도 스킨 |

[목록 110행](AvocadoEdition/member/index.php#L110)과 [상세 237행](AvocadoEdition/member/viewer.php#L237)은 각각 `member/skin/list.skin.php`와 `member/skin/viewer.skin.php`를 찾는다. [파일 선택 함수 861~892행](AvocadoEdition/extend/01_theme.lib.php#L861)은 해당 파일이 없으면 같은 경로의 루트 파일을 반환한다. 관계는 member 슬롯, 인벤토리는 [독립 inventory 슬롯](AvocadoEdition/extend/01_theme.lib.php#L51)을 따른다.

| 항목 | 판정 | 적용 순서와 예외 |
|---|---|---|
| 테마 프리셋 | 관리자 설정 | 유효한 관리자 미리보기 `?preset=N` → 조회 시기의 `ti_preset_id` → 글로벌 `cf_preset_id` → 프리셋 1번 순이다. 조회 시기는 유효한 `?time=`이 우선한다. |
| 슬롯 누락 | 관리자 설정 | 선택된 프리셋에 member 매핑이 없거나 유효하지 않으면 바로 루트로 간다. 글로벌 프리셋의 member 값을 다시 상속하지 않는다. |
| 사이트 디자인 | 관리자 설정 | 사이트 디자인이 비었거나 default이면 디자인 1번을 사용한다. 같은 루트 스킨도 시기별 공용 색·서체가 달라질 수 있다. 디자인 관리 사용 중지와 자체 색상 규칙은 별도로 확인한다. |
| 전용 CSS | 제한적 CSS | 기본 두 스킨은 루트 `css/member.css`를 직접 불러오고 목록에는 내부 스타일도 있다. 테마에 동명 CSS만 두어도 교체되지 않는다. 관리자 추가 CSS는 전역이므로 범위를 제한한다. |
| 리뉴얼·AU 데이터 | 운영 확인 | 이름은 비면 원본 이름을 유지한다. 두상·흉상·전신과 추가 항목은 해당 시기 값이 없으면 빈 값이다. 기숙사·클래스는 리뉴얼에서 이전 리뉴얼을 찾고 AU에서는 빈 값이 된다. |
| 이벤트 | 운영 확인 | 목록·상세 시기 탭에서 제외되고 직접 접근도 제한된다. 명시적으로 이벤트 시기를 요청하면 직전 공개 리뉴얼로 이동할 수 있어 최종 URL과 적용 프리셋을 확인한다. |

**코드 근거**　[시기 설정](AvocadoEdition/adm/config_time.php#L61) · [프리셋 편집](AvocadoEdition/adm/theme_preset_form.php#L206) · [프리셋 선택 160~293행](AvocadoEdition/extend/01_theme.lib.php#L160) · [추가 CSS](AvocadoEdition/adm/community_form.php#L289) · [루트 헤더](AvocadoEdition/head.sub.php#L88) · [시기별 이미지](AvocadoEdition/extend/00_time.lib.php#L445) · [소속 폴백](AvocadoEdition/extend/02_side_class_time.lib.php#L168) · [시기 이동](AvocadoEdition/extend/00_time.lib.php#L539)

## 4. 기능과 권한을 유지하기 위한 확인 사항

목록과 상세의 진입 파일은 그대로 두는 편이 안전하다. [테마 디스패처](AvocadoEdition/extend/01_theme.lib.php#L838)는 테마에 동일한 진입 파일이 있으면 그 파일을 실행하고 종료한다. 이 경우 루트 컨트롤러의 권한 검사와 모듈 호출을 건너뛸 수 있다.

| 대상 | 보존할 동작과 코드 위치 |
|---|---|
| 카드 클릭 | [목록 30~42행](AvocadoEdition/member/skin/list.skin.php#L30)에서 이미지는 캐릭터 ID와 시기를 전달하고 이름은 오너 쪽지 팝업을 연다. 카드 전체 링크나 액자가 두 동작을 가리지 않게 한다. |
| 호출·알림 | [게시판 호출 발송](AvocadoEdition/bbs/mmb/write_update.controller.php#L46), [기본 푸터](AvocadoEdition/tail.php#L26), [회원·알림 활성 검사](AvocadoEdition/ajax/call_polling.php#L4)를 유지한다. 전체 화면 배경이 알림과 팝업을 덮지 않는지 확인한다. |
| 탭·도구 | [상세 159~230행](AvocadoEdition/member/viewer.php#L159)의 `member_viewer_info`, `member_viewer_bag`, `member_viewer_relation`, `member_viewer_tabs`, `member_viewer_tools` 결과를 모두 출력한다. 탭 ID 정규화와 예약어 제외, [도구별 팝업 설정](AvocadoEdition/extend/character.lib.php#L277)을 유지한다. |
| 프로젝트 모듈 | [특성](AvocadoEdition/module/bbs_trait/bootstrap.php#L43)과 [대련 HP](AvocadoEdition/module/bbs_duel/bootstrap.php#L374)는 기본정보에, [편지 보내기와 반려동물](AvocadoEdition/module/reflammer_mail/bootstrap.php#L52)은 도구와 가방에 연결된다. 현재 기본 가방은 기존 문서 기준 커밋보다 확장 내용이 앞으로 이동했다. |
| 가방·관계 | [화폐 변환](AvocadoEdition/extend/00_money.lib.php#L22), [인벤토리 조회 필터](AvocadoEdition/inventory/list.inc.php#L7), [팝업 속성](AvocadoEdition/inventory/skin/list.skin.php#L11), [관계의 승인·시기·소유자 검사](AvocadoEdition/member/skin/relation.skin.php#L19) 및 검색·등록·수정 폼을 유지한다. |
| 접근 권한 | [목록 3~16행](AvocadoEdition/member/index.php#L3)과 [상세 4~85행](AvocadoEdition/member/viewer.php#L4)의 멤버란 권한, 양수 ID·존재 검사, 미승인 캐릭터의 본인·신청서 권한, 시기 및 비밀 항목 필터를 유지한다. CSS 숨김은 접근 제어 수단이 될 수 없다. |
| 입력 검증 | [목록 설정 저장](AvocadoEdition/adm/character_article_list_update.php#L45)은 열 수와 모드를 제한한다. 두상 크기 40~800은 폼 기준이며 해당 저장 코드에서는 정수로 변환한다. [정렬 허용 목록](AvocadoEdition/extend/character.lib.php#L219)을 유지하고 사용자 입력을 이미지 URL·HTML·CSS에 옮길 때 출력 위치에 맞게 검증한다. |

### 운영 확인 우선순위

1. **비공개 항목과 인벤토리**　[시기 1의 추가 값 로딩](AvocadoEdition/member/viewer.php#L104)은 공개 항목 목록과 별도로 값을 읽는다. [timeline의 고정 코드 출력](AvocadoEdition/theme/timeline/member/skin/viewer.skin.php#L197)이 비공개 항목과 겹치면 의도하지 않은 표시 가능성이 있다. 장비 영역도 기본 스킨과 달리 인벤토리 사용 조건을 직접 검사하지 않는다. 실제 노출 여부는 타인 계정 기준으로 확인해야 한다.
2. **시기와 소속**　활성 프리셋, 추가 CSS, 네 기숙사의 순서, 미배정 학생, 빈 기숙사, NPC 조합, 이미지 미등록과 AU 전환을 확인한다. timeline의 뒤로가기 링크는 시기를 명시하지 않는다.
3. **화면과 조작**　PC·태블릿·모바일에서 흉상만 있는 경우와 긴 전신, 탭 스크롤, 쪽지·편지·옷장·경험치, 호출 알림, 아이템 팝업, 본인과 타인의 관계 편집 버튼을 확인한다.

## 5. 검토 범위와 한계

이번 검토는 저장소 문서와 소스의 정적 분석이다. 운영 DB의 설정값과 브라우저 렌더링은 확인하지 않았다. 실행 중인 로컬 테스트 서버와 열람 가능한 테스트 화면을 확인하지 못해 실제 스크린샷은 포함하지 않았다. 대련 모듈이 활성화된 경우 프로필 조회만으로도 [HP 초기화 쿼리](AvocadoEdition/module/bbs_duel/lib.php#L58)가 실행될 수 있어 별도 서버나 DB를 기동하지 않았다. 소스, 관리자 설정, DB 및 배포 상태는 변경하지 않았다.
