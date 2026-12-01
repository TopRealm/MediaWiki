# 有兽档案馆 MediaWiki 仓库 · Copilot 指令

本仓库是 `wikimedia/mediawiki` 的下游分支，站点为有兽档案馆（youshou.wiki）。
上游代码占绝对多数，档案馆定制只是很小的一层差异。**默认尊重上游，改动要小而准。**

## 语言

- 对话、commit message、issue/PR 正文用**简体中文**。
- 代码注释跟随所在文件的既有语言，不要顺手翻译无关注释。
- i18n **值**的字形（简/繁）由该文件既有约定决定，详见 `instructions/i18n.instructions.md`。
  描述性文字用简体，但引用字面值时照抄，不要「顺手改简繁」。

## 分支与上游

- 工作分支命名 `<版本>-ysarchives`（如 `1.47-ysarchives`），基于对应 `REL1_XX`。
- `upstream` = wikimedia，`origin` = TopRealm。合并上游用 PR，不要直接 push 上游。
- 升级时先查 `RELEASE-NOTES-<版本>` 与 `includes/MainConfigSchema.php`，再动配置。
- 上游已重构/迁移的，**在新位置适配，不要保留旧路径或加兼容回退**。

## 提交信息

遵循 `.gitmessage` 的 `component: subject` 风格，标题 ≤50 字符。

### Co-author 必须写实际模型（重要）

**禁止**笼统写 `Co-authored-by: Copilot <...>`。必须写出本次实际调用的模型。

- 模型名取运行时实际解析出的模型标识，**去掉供应商/端点路由前缀**。
  例：`Yunheng/DeepSeek-V4.1-Flash-1017` → `DeepSeek-V4.1-Flash`。
- 一次任务中切换过模型，就把**实际参与产出的**模型都列上，逗号分隔于同一行。
- 邮箱用厂商 noreply 域名（本仓库约定，非官方注册地址，仅用于署名）：

  | 模型系列 | 署名示例 |
  |---|---|
  | Claude | `Co-authored-by: Claude Opus 5.5 <noreply@anthropic.com>` |
  | Qwen | `Co-authored-by: qwen4-max <noreply@alibaba-inc.com>` |
  | DeepSeek | `Co-authored-by: DeepSeek-V4.1-Flash <noreply@deepseek.com>` |
  | GLM | `Co-authored-by: GLM-5.3 <noreply@zhipuai.cn>` |
  | GPT | `Co-authored-by: GPT-5.5 <noreply@openai.com>` |
  | Gemini | `Co-authored-by: Gemini 3 Pro <noreply@google.com>` |

- 表中没有的系列，用同构格式 `<厂商 noreply 域名>`；**不确定型号就先确认，不要退回写 `Copilot`**。
- 上游 Wikimedia 提交用的 `Assisted-by:` 是 Gerrit 约定，**本仓库自有提交统一用 `Co-authored-by:`**，
  以便 GitHub 正确归属；重放上游提交时不要改写其原有 trailer。

## Issue / PR 更新要简洁（重要）

进度更新是给人快速扫读的，不是写报告。

- **默认 ≤10 行**。只写：做完了什么、结论是什么、卡在哪。
- 用一两行表格或短列表，**不要**贴长 diff、完整文件内容、命令原始输出、逐条探查过程。
- 证据只留关键定位（`文件:行号`、commit sha、命令名+结果），不要贴整段日志。
- 一条 issue 只发**一条**汇总评论；有补充就编辑它，不要连发多条。
- 勾选清单只勾**真正做完**的；部分完成保持未勾并在评论里一句话说明。
- 没有全部验收通过就**不要关 issue**；用 `Refs #N`，不要误用 `Fixes #N`。
- 详细核对表这类长内容，放 PR 描述或单独文档，issue 里只留链接与结论。
- 跨仓库引用写全 `TopRealm/仓库#N`；本仓库可简写 `#N`。

## 验证

按改动范围选最小命令，别一上来跑全量。

```bash
php -l <file>                     # 单文件语法
composer lint                     # parallel-lint
composer phpcs                    # 代码风格（phpcbf 可自动修）
composer test                     # lint + phpcs + minus-x
composer phpunit:unit             # 核心与扩展单元测试
composer phan                     # 静态分析
npm run lint                      # JS/CSS/i18n（grunt）
npm run jest                      # JS 单测
```

- **phpunit 入口在 1.46 后已变**：根目录是 `phpunit.xml.template`，
  由 `composer phpunit:config`（`tests/phpunit/generatePHPUnitConfig.php`）生成配置，不要找 `phpunit.xml.dist`。
- 跑不动就**如实说明缺什么**（vendor 未初始化、缺 PHP 扩展、无 composer 等），
  不要把「语法检查通过」说成「测试通过」。
- JSON 改完至少解析一遍；i18n 还要跑 `npm run lint` 的 banana 检查。

## 环境

- 开发机为 **Windows**，路径用反斜杠；PowerShell 里用 `;` 串接，不要 `&&` 接关键字。
- `LocalSettings.php` 在本仓库**入库**（`.gitignore` 已解除忽略），上游则忽略它。
  切分支会物理删除该文件，**切之前先备份**。
- 不要把密钥写进入库文件；`LocalSettings.php` 里的敏感值一律 `require` 外部
  `YsArchives-Settings/*.php`。
