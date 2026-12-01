---
applyTo: "LocalSettings.php,CREDITS,robots.txt,resources/assets/**,.gitignore,.github/**"
---

# 档案馆定制层

这些文件是**有兽档案馆的定制**，上游多数不存在或内容不同。
不要当作「与上游不一致」而清理、删除或还原成上游版本。

| 文件 | 说明 |
|---|---|
| `LocalSettings.php` | 站点配置，本仓库入库（上游忽略它）。敏感值 `require` 外部 `YsArchives-Settings/*.php` |
| `CREDITS` | 上游 contributor list + 档案馆编者区块 |
| `robots.txt` | 站点爬虫规则，上游无此文件 |
| `resources/assets/` 内 SafeLine / cc-by-sa / poweredby 图 | 品牌资源，上游无 |
| `.gitignore` | 上游规则 + 馆内静态路径；已解除 `/LocalSettings.php` 忽略 |
| `.github/` | issue/PR 模板与本指令，上游无 |

## 跨版本重放

- **以上游新版本为主**。上游已改的结构就顺着改，不要把旧版本的写法搬回来。
  例：`CREDITS` 在 1.47 用 `{{int:version-credits-contributors}}`，
  就沿用它，不要退回硬编码 `== Contributors ==`。
- 上游新增的规则默认保留（如 `.gitignore` 的 `/logs`），只叠加真正需要的定制。
- 上游已修复的本地补丁**直接丢弃**，不要重复搬运；先在新版本里核实是否已上游化。
- 文件被上游移动/重命名的，在新路径重放，不保留旧路径副本。
- 重放后产出「保留 / 丢弃 / 冲突」核对表；长表放 PR，issue 里只留结论。

## 注意

- 切分支会物理删除 `LocalSettings.php`（新旧分支跟踪状态不同），**切前先备份**。
- 改 `LocalSettings.php` 前对照 `includes/MainConfigSchema.php` 确认配置项仍存在；
  不在核心 schema 的可能是扩展变量，别误判为「已移除」。
- 品牌资源路径多为绝对 URL（`image.youshou.wiki`），改路径前先确认引用方。