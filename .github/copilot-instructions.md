# 有兽档案馆 MediaWiki · Copilot 指令

`wikimedia/mediawiki` 下游分支，站点 youshou.wiki。上游代码占绝大多数，档案馆定制只是薄薄一层：**默认尊重上游，改动小而准**。

## 提交署名

禁止笼统写 `Co-authored-by: Copilot`，必须写本次**实际调用的模型**。

- 取运行时模型标识，去掉端点前缀：`阿里云按量阿孙/qwen4-max` → `qwen4-max`
- 中途换过模型，则同行列出全部实际产出者
- 格式 `Co-authored-by: <模型名> <noreply@厂商域名>`，例如
  `Claude Opus 5.5 <noreply@anthropic.com>`、`qwen4-max <noreply@alibaba-inc.com>`、
  `DeepSeek-V4.1-Flash <noreply@deepseek.com>`、`GLM-5.3 <noreply@zhipuai.cn>`
- 型号不确定就先确认，**不准退回写 `Copilot`**
- 上游提交用 Gerrit 的 `Assisted-by:`，重放时不改写；本仓库自有提交用 `Co-authored-by:`

## Issue / PR 更新

给人扫读，不是写报告。

- **默认 ≤10 行**：做完了什么、结论、卡在哪
- 不贴长 diff、完整文件、命令原始输出、探查过程
- 证据只留 `文件:行号`、commit sha、命令名 + 结果
- 一条 issue 一条汇总评论，补充靠编辑而非连发
- 回写 issue/评论正文**必须保留换行**：用 `-Raw` 读、整串写；禁止 PowerShell 数组 + `Set-Content -NoNewline`（会把多行压成单行毁掉排版）
- 只勾真正做完的；未全验收不关 issue，用 `Refs #N` 而非 `Fixes #N`
- 长核对表放 PR，issue 只留链接
- 跨仓库引用写全 `TopRealm/仓库#N`
- **服务端核查只写最小结论**（满足/不满足/缺口项），不披露版本、参数、路径、配置值等细节；详细数据留本地运维文档

## 改动准则

- 对话与 commit/issue 用简体中文；**i18n 值的简繁沿用该文件既有字形**，不顺手统一
- 上游已迁移或重构的，在新位置适配，不留旧路径与兼容回退
  （如 `Names.php` 已移到 `includes/Languages/Data/`）
- i18n **只改上游已有键，不新增**，以减少与上游后续修改的冲突面
- 1.47 起消息拆到 `languageconverter/` 等子目录，合并规则是**先写入者胜**；
  定制要落在该语言自身文件里直接命中，不依赖回退链
- `LocalSettings.php`、`CREDITS`、`robots.txt`、`resources/assets/` 品牌图、`.github/`
  属档案馆定制，不是「与上游不一致」，不要清理或还原成上游版本
- 密钥不入库，敏感值 `require` 外部 `YsArchives-Settings/*.php`

## 依赖与已弃用仓库

- vendor **由服务器对 core/extensions/skins 跑 composer 生成**
  （`composer-merge-plugin` + `composer.local.json`），不是独立仓库，不要提议同步 vendor 镜像
- 已归档仓库不再纳入任何 issue 或工作：`mediawiki-vendor`、`MediaWiki-Patchset`、
  `IndexNow-AutoSubmit`、`AISEOMeta`、`InterfaceCodes`、`Twinkle`、`oa-web-render`
- **归档仓库 ≠ 功能弃用**：如 Twinkle 小工具仍在 `YsArchives-Gadgets` 维护，
  判断前先确认功能是否还在用

## 验证

按改动范围选最小命令：`php -l <file>`、`composer lint`、`composer phpcs`、
`composer phpunit:unit`、`composer phan`、`npm run lint`（含 banana i18n 检查）、`npm run jest`。

- phpunit 入口已变：配置由 `composer phpunit:config` 从 `phpunit.xml.template` 生成，没有 `phpunit.xml.dist`
- 跑不动就说清缺什么（vendor / PHP 扩展 / composer），**别把语法检查通过说成测试通过**

## 环境

Windows，路径用反斜杠；PowerShell 用 `;` 串接命令。
`LocalSettings.php` 本仓库入库、上游忽略它，**切分支会物理删除该文件，切前先备份**。