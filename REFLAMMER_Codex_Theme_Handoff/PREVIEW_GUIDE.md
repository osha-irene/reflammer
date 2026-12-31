# 확정 시안 열람 안내
`previews/index.html`을 먼저 엽니다. 데모 화면은 운영 사이트와 독립적인 로컬 HTML이며, 샘플 데이터와 역사 이미지가 포함되어 있습니다. 실제 구현은 최종 명세 기준입니다. 이전 대화에서 선택된 시안을 추출하고 최신 메뉴 색상에 맞췄습니다. 여기에 실리지 않은 미승인 시안은 구현 대상으로 간주하지 않습니다.

| 파일 | 승인된 부분 | 열람 방법 / 주의 |
|---|---|---|
| [01-main.html](previews/01-main.html) | 완만한 이동안(304px/44px), 메인 중앙형·균형형·로제트 | 1920×1080 비율을 유지하는 참조, 실제 콘텐츠 너비에 맞게 축소 표시 |
| [02-menu-type.html](previews/02-menu-type.html) | B Latin Modern Caps | 메뉴 서체/로고 조합. 로고 R은 임시; 메뉴 폭·배치는 01 우선 |
| [03-acanthus.html](previews/03-acanthus.html) | 첫 번째 아칸서스 스크롤 | 상세 문양 참고. 초기 메뉴 폭과 초기 메뉴 서체는 01/02 우선 |
| [04-world.html](previews/04-world.html) | A+목차 고정, B 명조/고딕 조합 | 목차 클릭 및 본문 스크롤; 제목 웨이트는 명세대로 조금 묵직하게 |
| [05-profile.html](previews/05-profile.html) | 최신 상세, 황동 부조 스탯, B 가방, A 관계, 모달 | 탭 클릭, 펫 수·소유자 상태 변경, 확대/전체 보기. 기숙사색 데모는 기술 검토 대상 |
| [06-profile-images.html](previews/06-profile-images.html) | 흉상만/전신만/전신+흉상 증명사진 배치 | 이미지 상태만 참고, 옛 스탯 및 기타 상세 스타일은 05가 우선 |
| [07-mmb.html](previews/07-mmb.html) | A 일반 기록 및 특수 메시지, C 액자, 중앙 점수, D6/D2 최종 | 보기/종류 선택(주사위, 대련, 결투, 아이템, 전체); 팔레트 전환은 구현 방향 데모 |
| [08-reply.html](previews/08-reply.html) | 댓글 C 본문 우선형 | 댓글 입력만 기준. 원래 글쓰기 화면은 변경하지 않기로 했으므로 작성 데모는 구현 대상 아님 |
| [09-common.html](previews/09-common.html) | 최종 공용 디자인, B 음각 슬롯, 밝은 메뉴 | 공통 디자인 기준 최우선. 비교표 안 B만 채택, A/C 미채택 |
| [10-shop.html](previews/10-shop.html) | 상점 B 기존 배치+슬롯형 | 기존 상세/구매 위치. 슬롯 표면은 최종 B 음각에 맞춤 |

멤버 목록·마이페이지·공지/일반 게시판·로그인은 기존 구조를 유지하기로 했으므로 별도의 재구성 시안을 확정물로 동봉하지 않았습니다. 기존 코드에 09의 공통 디자인 및 명세의 작은 조정만 적용합니다. 인트로·엔터·타임라인은 이번 작업 범위 밖입니다.

## 시안의 자산
- D 판화: Culzean Castle engraving (1818), Wikimedia Commons(명세 링크).
- 전시용 역사 자료: Glasgow University Library MS Murray 591 Hutchesons' Hospital schoolboy; Catherine Lusurier, Portrait of a Young Boy (National Gallery of Art/CC0). 관계/대련 데모: Octave Tassaert, Portrait of a Young Woman (Cleveland Museum of Art/CC0), Portrait of a Young Boy (MET DP800486/CC0). 원래 시안의 자산 주석도 보존했습니다. 운영에 쓰기 전 출처·권리 확인.
- 상점/공통 UI에 사용된 샌디는 사용자의 프로젝트 화면 속 테스트 아이템입니다. 해당 원본 시안에는 CSS로 아이콘 부분을 표시하는 이미지가 내장되어 있으므로 이 인계 파일은 사용자와 Codex의 **비공개 검토용**으로만 사용합니다. 공개 배포 자산으로 재사용하지 않습니다.
- 예시 이미지·이름·로고·텍스트는 실제 콘텐츠가 아닙니다. 외부 게임/타 커뮤니티 참고 스크린샷이나 생성형 AI 이미지(새로운 이미지)는 포함하지 않았습니다.
- 서체의 원본 시안 내 라이선스 주석 유지. Lucide 로컬 아이콘 사용 및 라이선스 동봉. 시스템에서 제공하는 샘플 아이콘과 CSS/캔버스 장식은 실제 디자인 자산 확정과 구별합니다.

## 검증 범위
- 확정 variant를 우선 표시하고, 여러 상태 비교를 위해 필요한 데모 컨트롤을 보존했습니다.
- 이전 화면에 표시했던 HTML을 독립 실행용으로 감싸고 루트 CSS/아이콘 도우미를 추가했습니다. 이전 시안의 텍스트/배치까지 운영 코드로 복사하지 마세요.
- 인계 시점에 실제 크로미움 실행 파일을 사용할 수 없어 새로 포장된 HTML을 브라우저에서 재렌더링하지 못했습니다. 소스·스크립트 정적 검사와 ZIP 무결성 검사 대상으로 삼으며, Codex에서 브라우저를 열어 시안과 구현을 검증하는 것이 필요합니다.
