<?php

/*
 * infrawrench/sdk v1.140.0 | MIT | Copyright (c) 2026 Infrawrench Services, Inc.
 * https://github.com/Infrawrench/Infrawrench
 *
 * Generated from the Infrawrench API OpenAPI 3.1 spec (API version 1.140.0).
 *
 * DO NOT EDIT. Regenerate with:
 *   pnpm --filter @infrawrench/web generate:sdk
 *
 * Internal routes are absent by construction: the generator consumes the same
 * published spec that /openapi.json serves, which drops every operation
 * marked x-internal.
 */

declare(strict_types=1);

namespace Infrawrench\Sdk;

use Infrawrench\Sdk\Api\AccessRequestsNamespace;
use Infrawrench\Sdk\Api\AccessReviewNamespace;
use Infrawrench\Sdk\Api\AccountsNamespace;
use Infrawrench\Sdk\Api\AgentLinkNamespace;
use Infrawrench\Sdk\Api\AgentLinksNamespace;
use Infrawrench\Sdk\Api\AgentNamespace;
use Infrawrench\Sdk\Api\AgentRegistrationsNamespace;
use Infrawrench\Sdk\Api\AgentsNamespace;
use Infrawrench\Sdk\Api\AiAttributionNamespace;
use Infrawrench\Sdk\Api\AlertEmailNamespace;
use Infrawrench\Sdk\Api\AlertRulesNamespace;
use Infrawrench\Sdk\Api\ApiKeysNamespace;
use Infrawrench\Sdk\Api\AppsNamespace;
use Infrawrench\Sdk\Api\ArtifactsNamespace;
use Infrawrench\Sdk\Api\AssociationsNamespace;
use Infrawrench\Sdk\Api\AuditLogsNamespace;
use Infrawrench\Sdk\Api\AuthNamespace;
use Infrawrench\Sdk\Api\AwsPricingNamespace;
use Infrawrench\Sdk\Api\BackupsNamespace;
use Infrawrench\Sdk\Api\BastionsNamespace;
use Infrawrench\Sdk\Api\BillingNamespace;
use Infrawrench\Sdk\Api\BillingProfilesNamespace;
use Infrawrench\Sdk\Api\BillingRulesNamespace;
use Infrawrench\Sdk\Api\BlastRadiusNamespace;
use Infrawrench\Sdk\Api\BudgetsNamespace;
use Infrawrench\Sdk\Api\BusinessMetricsNamespace;
use Infrawrench\Sdk\Api\CalendarNamespace;
use Infrawrench\Sdk\Api\CarbonNamespace;
use Infrawrench\Sdk\Api\ChangeFreezesNamespace;
use Infrawrench\Sdk\Api\ChangesNamespace;
use Infrawrench\Sdk\Api\ChatNamespace;
use Infrawrench\Sdk\Api\CiNamespace;
use Infrawrench\Sdk\Api\CommitmentsNamespace;
use Infrawrench\Sdk\Api\ComplianceNamespace;
use Infrawrench\Sdk\Api\ConfigNamespace;
use Infrawrench\Sdk\Api\ConnectNamespace;
use Infrawrench\Sdk\Api\CostAlertsNamespace;
use Infrawrench\Sdk\Api\CostAnnotationsNamespace;
use Infrawrench\Sdk\Api\CostCanvasesNamespace;
use Infrawrench\Sdk\Api\CostCentresNamespace;
use Infrawrench\Sdk\Api\CostExportsNamespace;
use Infrawrench\Sdk\Api\CostReportAnomalyAlertsNamespace;
use Infrawrench\Sdk\Api\CostReportFoldersNamespace;
use Infrawrench\Sdk\Api\CostReportNotificationsNamespace;
use Infrawrench\Sdk\Api\CostReportsNamespace;
use Infrawrench\Sdk\Api\CostScenariosNamespace;
use Infrawrench\Sdk\Api\CostVisibilityNamespace;
use Infrawrench\Sdk\Api\CostsNamespace;
use Infrawrench\Sdk\Api\CredentialHygieneNamespace;
use Infrawrench\Sdk\Api\CreditsNamespace;
use Infrawrench\Sdk\Api\CryptoNamespace;
use Infrawrench\Sdk\Api\CurrencyNamespace;
use Infrawrench\Sdk\Api\CustomCostSourcesNamespace;
use Infrawrench\Sdk\Api\CustomGraphsNamespace;
use Infrawrench\Sdk\Api\DashboardNotificationsNamespace;
use Infrawrench\Sdk\Api\DashboardsNamespace;
use Infrawrench\Sdk\Api\DependencyGraphNamespace;
use Infrawrench\Sdk\Api\DigestNamespace;
use Infrawrench\Sdk\Api\DnsNamespace;
use Infrawrench\Sdk\Api\DockerNamespace;
use Infrawrench\Sdk\Api\DoraNamespace;
use Infrawrench\Sdk\Api\EnvFilesNamespace;
use Infrawrench\Sdk\Api\EnvironmentDiffNamespace;
use Infrawrench\Sdk\Api\EnvironmentsNamespace;
use Infrawrench\Sdk\Api\EventSubscriptionsNamespace;
use Infrawrench\Sdk\Api\ExpiringNamespace;
use Infrawrench\Sdk\Api\ExtendedSupportNamespace;
use Infrawrench\Sdk\Api\GitNamespace;
use Infrawrench\Sdk\Api\GithubIssuesNamespace;
use Infrawrench\Sdk\Api\GithubNamespace;
use Infrawrench\Sdk\Api\HeartbeatsNamespace;
use Infrawrench\Sdk\Api\HostingNamespace;
use Infrawrench\Sdk\Api\IacNamespace;
use Infrawrench\Sdk\Api\IdleFindingsNamespace;
use Infrawrench\Sdk\Api\IncidentsNamespace;
use Infrawrench\Sdk\Api\InstancePricingNamespace;
use Infrawrench\Sdk\Api\InvitationsNamespace;
use Infrawrench\Sdk\Api\InvoicesNamespace;
use Infrawrench\Sdk\Api\IssueWebhooksNamespace;
use Infrawrench\Sdk\Api\JiraNamespace;
use Infrawrench\Sdk\Api\JitAccessNamespace;
use Infrawrench\Sdk\Api\K8sEfficiencyReportsNamespace;
use Infrawrench\Sdk\Api\KvNamespace;
use Infrawrench\Sdk\Api\LeakedSecretsNamespace;
use Infrawrench\Sdk\Api\LeasesNamespace;
use Infrawrench\Sdk\Api\LinearNamespace;
use Infrawrench\Sdk\Api\LiveNamespace;
use Infrawrench\Sdk\Api\LogWorkspacesNamespace;
use Infrawrench\Sdk\Api\ManagedAccountsNamespace;
use Infrawrench\Sdk\Api\MetricAlertsNamespace;
use Infrawrench\Sdk\Api\MigrationEstimatesNamespace;
use Infrawrench\Sdk\Api\MomentNamespace;
use Infrawrench\Sdk\Api\MsteamsNamespace;
use Infrawrench\Sdk\Api\NetworkFlowsNamespace;
use Infrawrench\Sdk\Api\OffboardingsNamespace;
use Infrawrench\Sdk\Api\OnCallNamespace;
use Infrawrench\Sdk\Api\OrgsNamespace;
use Infrawrench\Sdk\Api\OrphansNamespace;
use Infrawrench\Sdk\Api\OwnershipNamespace;
use Infrawrench\Sdk\Api\PagesNamespace;
use Infrawrench\Sdk\Api\PagingIncidentsNamespace;
use Infrawrench\Sdk\Api\PagingProvidersNamespace;
use Infrawrench\Sdk\Api\PagingWebhooksNamespace;
use Infrawrench\Sdk\Api\PingNamespace;
use Infrawrench\Sdk\Api\PostureNamespace;
use Infrawrench\Sdk\Api\PrChecksNamespace;
use Infrawrench\Sdk\Api\PriceCatalogNamespace;
use Infrawrench\Sdk\Api\ProbesNamespace;
use Infrawrench\Sdk\Api\ProductsNamespace;
use Infrawrench\Sdk\Api\ProfileNamespace;
use Infrawrench\Sdk\Api\ProviderOauthNamespace;
use Infrawrench\Sdk\Api\QueryMonitorsNamespace;
use Infrawrench\Sdk\Api\QuotasNamespace;
use Infrawrench\Sdk\Api\ResourceReportsNamespace;
use Infrawrench\Sdk\Api\ResourcesNamespace;
use Infrawrench\Sdk\Api\RightsizingNamespace;
use Infrawrench\Sdk\Api\RunbooksNamespace;
use Infrawrench\Sdk\Api\SavedCostFiltersNamespace;
use Infrawrench\Sdk\Api\SavingsNamespace;
use Infrawrench\Sdk\Api\SavingsViewsNamespace;
use Infrawrench\Sdk\Api\SchedulesNamespace;
use Infrawrench\Sdk\Api\ScorecardsNamespace;
use Infrawrench\Sdk\Api\SearchNamespace;
use Infrawrench\Sdk\Api\SeatsNamespace;
use Infrawrench\Sdk\Api\ServicesNamespace;
use Infrawrench\Sdk\Api\SessionRecordingsNamespace;
use Infrawrench\Sdk\Api\SftpNamespace;
use Infrawrench\Sdk\Api\SharedConsolesNamespace;
use Infrawrench\Sdk\Api\SharingNamespace;
use Infrawrench\Sdk\Api\SlackNamespace;
use Infrawrench\Sdk\Api\SlosNamespace;
use Infrawrench\Sdk\Api\SqlNamespace;
use Infrawrench\Sdk\Api\SshFanoutNamespace;
use Infrawrench\Sdk\Api\SshKeysNamespace;
use Infrawrench\Sdk\Api\SshTunnelsNamespace;
use Infrawrench\Sdk\Api\StarredNamespace;
use Infrawrench\Sdk\Api\StatusIncidentsNamespace;
use Infrawrench\Sdk\Api\StatusNamespace;
use Infrawrench\Sdk\Api\StatusPagesNamespace;
use Infrawrench\Sdk\Api\StorageNamespace;
use Infrawrench\Sdk\Api\TagKeysNamespace;
use Infrawrench\Sdk\Api\TagPolicyNamespace;
use Infrawrench\Sdk\Api\TeamNamespace;
use Infrawrench\Sdk\Api\VirtualTagsNamespace;
use Infrawrench\Sdk\Api\VulnerabilitiesNamespace;
use Infrawrench\Sdk\Api\WallboardNamespace;
use Infrawrench\Sdk\Api\WhoamiNamespace;
use Infrawrench\Sdk\Api\WorkflowApprovalsNamespace;
use Infrawrench\Sdk\Api\WorkflowSecretsNamespace;
use Infrawrench\Sdk\Api\WorkflowsNamespace;
use Infrawrench\Sdk\Http\HttpSender;
use Infrawrench\Sdk\Internal\Transport;

/**
 * A client for the Infrawrench API.
 *
 * ```php
 * $client = new APIV1Client(apiKey: getenv('INFRAWRENCH_API_KEY') ?: null, orgId: $orgId);
 * $accounts = $client->accounts->list();
 * ```
 *
 * Namespaces hang off plain readonly properties rather than a `__get` shim. A typo in
 * `$client->acounts->list()` is then a static-analysis error instead of a runtime one, and an
 * editor can complete the tree, which `__get` cannot offer at any price. The cost is one small
 * object per namespace, built once per client.
 */
final class APIV1Client
{
    /**
     * Shared request plumbing.
     *
     * Public so a caller can read the resolved base URL, but not part of the stable surface.
     */
    public readonly Transport $transport;

    /** `$client->accessRequests` */
    public readonly AccessRequestsNamespace $accessRequests;

    /** `$client->accessReview` */
    public readonly AccessReviewNamespace $accessReview;

    /** `$client->accounts` */
    public readonly AccountsNamespace $accounts;

    /** `$client->agent` */
    public readonly AgentNamespace $agent;

    /** `$client->agentLink` */
    public readonly AgentLinkNamespace $agentLink;

    /** `$client->agentLinks` */
    public readonly AgentLinksNamespace $agentLinks;

    /** `$client->agentRegistrations` */
    public readonly AgentRegistrationsNamespace $agentRegistrations;

    /** `$client->agents` */
    public readonly AgentsNamespace $agents;

    /** `$client->aiAttribution` */
    public readonly AiAttributionNamespace $aiAttribution;

    /** `$client->alertEmail` */
    public readonly AlertEmailNamespace $alertEmail;

    /** `$client->alertRules` */
    public readonly AlertRulesNamespace $alertRules;

    /** `$client->apiKeys` */
    public readonly ApiKeysNamespace $apiKeys;

    /** `$client->apps` */
    public readonly AppsNamespace $apps;

    /** `$client->artifacts` */
    public readonly ArtifactsNamespace $artifacts;

    /** `$client->associations` */
    public readonly AssociationsNamespace $associations;

    /** `$client->auditLogs` */
    public readonly AuditLogsNamespace $auditLogs;

    /** `$client->auth` */
    public readonly AuthNamespace $auth;

    /** `$client->awsPricing` */
    public readonly AwsPricingNamespace $awsPricing;

    /** `$client->backups` */
    public readonly BackupsNamespace $backups;

    /** `$client->bastions` */
    public readonly BastionsNamespace $bastions;

    /** `$client->billing` */
    public readonly BillingNamespace $billing;

    /** `$client->billingProfiles` */
    public readonly BillingProfilesNamespace $billingProfiles;

    /** `$client->billingRules` */
    public readonly BillingRulesNamespace $billingRules;

    /** `$client->blastRadius` */
    public readonly BlastRadiusNamespace $blastRadius;

    /** `$client->budgets` */
    public readonly BudgetsNamespace $budgets;

    /** `$client->businessMetrics` */
    public readonly BusinessMetricsNamespace $businessMetrics;

    /** `$client->calendar` */
    public readonly CalendarNamespace $calendar;

    /** `$client->carbon` */
    public readonly CarbonNamespace $carbon;

    /** `$client->changeFreezes` */
    public readonly ChangeFreezesNamespace $changeFreezes;

    /** `$client->changes` */
    public readonly ChangesNamespace $changes;

    /** `$client->chat` */
    public readonly ChatNamespace $chat;

    /** `$client->ci` */
    public readonly CiNamespace $ci;

    /** `$client->commitments` */
    public readonly CommitmentsNamespace $commitments;

    /** `$client->compliance` */
    public readonly ComplianceNamespace $compliance;

    /** `$client->config` */
    public readonly ConfigNamespace $config;

    /** `$client->connect` */
    public readonly ConnectNamespace $connect;

    /** `$client->costAlerts` */
    public readonly CostAlertsNamespace $costAlerts;

    /** `$client->costAnnotations` */
    public readonly CostAnnotationsNamespace $costAnnotations;

    /** `$client->costCanvases` */
    public readonly CostCanvasesNamespace $costCanvases;

    /** `$client->costCentres` */
    public readonly CostCentresNamespace $costCentres;

    /** `$client->costExports` */
    public readonly CostExportsNamespace $costExports;

    /** `$client->costReportAnomalyAlerts` */
    public readonly CostReportAnomalyAlertsNamespace $costReportAnomalyAlerts;

    /** `$client->costReportFolders` */
    public readonly CostReportFoldersNamespace $costReportFolders;

    /** `$client->costReportNotifications` */
    public readonly CostReportNotificationsNamespace $costReportNotifications;

    /** `$client->costReports` */
    public readonly CostReportsNamespace $costReports;

    /** `$client->costScenarios` */
    public readonly CostScenariosNamespace $costScenarios;

    /** `$client->costVisibility` */
    public readonly CostVisibilityNamespace $costVisibility;

    /** `$client->costs` */
    public readonly CostsNamespace $costs;

    /** `$client->credentialHygiene` */
    public readonly CredentialHygieneNamespace $credentialHygiene;

    /** `$client->credits` */
    public readonly CreditsNamespace $credits;

    /** `$client->crypto` */
    public readonly CryptoNamespace $crypto;

    /** `$client->currency` */
    public readonly CurrencyNamespace $currency;

    /** `$client->customCostSources` */
    public readonly CustomCostSourcesNamespace $customCostSources;

    /** `$client->customGraphs` */
    public readonly CustomGraphsNamespace $customGraphs;

    /** `$client->dashboardNotifications` */
    public readonly DashboardNotificationsNamespace $dashboardNotifications;

    /** `$client->dashboards` */
    public readonly DashboardsNamespace $dashboards;

    /** `$client->dependencyGraph` */
    public readonly DependencyGraphNamespace $dependencyGraph;

    /** `$client->digest` */
    public readonly DigestNamespace $digest;

    /** `$client->dns` */
    public readonly DnsNamespace $dns;

    /** `$client->docker` */
    public readonly DockerNamespace $docker;

    /** `$client->dora` */
    public readonly DoraNamespace $dora;

    /** `$client->envFiles` */
    public readonly EnvFilesNamespace $envFiles;

    /** `$client->environmentDiff` */
    public readonly EnvironmentDiffNamespace $environmentDiff;

    /** `$client->environments` */
    public readonly EnvironmentsNamespace $environments;

    /** `$client->eventSubscriptions` */
    public readonly EventSubscriptionsNamespace $eventSubscriptions;

    /** `$client->expiring` */
    public readonly ExpiringNamespace $expiring;

    /** `$client->extendedSupport` */
    public readonly ExtendedSupportNamespace $extendedSupport;

    /** `$client->git` */
    public readonly GitNamespace $git;

    /** `$client->github` */
    public readonly GithubNamespace $github;

    /** `$client->githubIssues` */
    public readonly GithubIssuesNamespace $githubIssues;

    /** `$client->heartbeats` */
    public readonly HeartbeatsNamespace $heartbeats;

    /** `$client->hosting` */
    public readonly HostingNamespace $hosting;

    /** `$client->iac` */
    public readonly IacNamespace $iac;

    /** `$client->idleFindings` */
    public readonly IdleFindingsNamespace $idleFindings;

    /** `$client->incidents` */
    public readonly IncidentsNamespace $incidents;

    /** `$client->instancePricing` */
    public readonly InstancePricingNamespace $instancePricing;

    /** `$client->invitations` */
    public readonly InvitationsNamespace $invitations;

    /** `$client->invoices` */
    public readonly InvoicesNamespace $invoices;

    /** `$client->issueWebhooks` */
    public readonly IssueWebhooksNamespace $issueWebhooks;

    /** `$client->jira` */
    public readonly JiraNamespace $jira;

    /** `$client->jitAccess` */
    public readonly JitAccessNamespace $jitAccess;

    /** `$client->k8sEfficiencyReports` */
    public readonly K8sEfficiencyReportsNamespace $k8sEfficiencyReports;

    /** `$client->kv` */
    public readonly KvNamespace $kv;

    /** `$client->leakedSecrets` */
    public readonly LeakedSecretsNamespace $leakedSecrets;

    /** `$client->leases` */
    public readonly LeasesNamespace $leases;

    /** `$client->linear` */
    public readonly LinearNamespace $linear;

    /** `$client->live` */
    public readonly LiveNamespace $live;

    /** `$client->logWorkspaces` */
    public readonly LogWorkspacesNamespace $logWorkspaces;

    /** `$client->managedAccounts` */
    public readonly ManagedAccountsNamespace $managedAccounts;

    /** `$client->metricAlerts` */
    public readonly MetricAlertsNamespace $metricAlerts;

    /** `$client->migrationEstimates` */
    public readonly MigrationEstimatesNamespace $migrationEstimates;

    /** `$client->moment` */
    public readonly MomentNamespace $moment;

    /** `$client->msteams` */
    public readonly MsteamsNamespace $msteams;

    /** `$client->networkFlows` */
    public readonly NetworkFlowsNamespace $networkFlows;

    /** `$client->offboardings` */
    public readonly OffboardingsNamespace $offboardings;

    /** `$client->onCall` */
    public readonly OnCallNamespace $onCall;

    /** `$client->orgs` */
    public readonly OrgsNamespace $orgs;

    /** `$client->orphans` */
    public readonly OrphansNamespace $orphans;

    /** `$client->ownership` */
    public readonly OwnershipNamespace $ownership;

    /** `$client->pages` */
    public readonly PagesNamespace $pages;

    /** `$client->pagingIncidents` */
    public readonly PagingIncidentsNamespace $pagingIncidents;

    /** `$client->pagingProviders` */
    public readonly PagingProvidersNamespace $pagingProviders;

    /** `$client->pagingWebhooks` */
    public readonly PagingWebhooksNamespace $pagingWebhooks;

    /** `$client->ping` */
    public readonly PingNamespace $ping;

    /** `$client->posture` */
    public readonly PostureNamespace $posture;

    /** `$client->prChecks` */
    public readonly PrChecksNamespace $prChecks;

    /** `$client->priceCatalog` */
    public readonly PriceCatalogNamespace $priceCatalog;

    /** `$client->probes` */
    public readonly ProbesNamespace $probes;

    /** `$client->products` */
    public readonly ProductsNamespace $products;

    /** `$client->profile` */
    public readonly ProfileNamespace $profile;

    /** `$client->providerOauth` */
    public readonly ProviderOauthNamespace $providerOauth;

    /** `$client->queryMonitors` */
    public readonly QueryMonitorsNamespace $queryMonitors;

    /** `$client->quotas` */
    public readonly QuotasNamespace $quotas;

    /** `$client->resourceReports` */
    public readonly ResourceReportsNamespace $resourceReports;

    /** `$client->resources` */
    public readonly ResourcesNamespace $resources;

    /** `$client->rightsizing` */
    public readonly RightsizingNamespace $rightsizing;

    /** `$client->runbooks` */
    public readonly RunbooksNamespace $runbooks;

    /** `$client->savedCostFilters` */
    public readonly SavedCostFiltersNamespace $savedCostFilters;

    /** `$client->savings` */
    public readonly SavingsNamespace $savings;

    /** `$client->savingsViews` */
    public readonly SavingsViewsNamespace $savingsViews;

    /** `$client->schedules` */
    public readonly SchedulesNamespace $schedules;

    /** `$client->scorecards` */
    public readonly ScorecardsNamespace $scorecards;

    /** `$client->search` */
    public readonly SearchNamespace $search;

    /** `$client->seats` */
    public readonly SeatsNamespace $seats;

    /** `$client->services` */
    public readonly ServicesNamespace $services;

    /** `$client->sessionRecordings` */
    public readonly SessionRecordingsNamespace $sessionRecordings;

    /** `$client->sftp` */
    public readonly SftpNamespace $sftp;

    /** `$client->sharedConsoles` */
    public readonly SharedConsolesNamespace $sharedConsoles;

    /** `$client->sharing` */
    public readonly SharingNamespace $sharing;

    /** `$client->slack` */
    public readonly SlackNamespace $slack;

    /** `$client->slos` */
    public readonly SlosNamespace $slos;

    /** `$client->sql` */
    public readonly SqlNamespace $sql;

    /** `$client->sshFanout` */
    public readonly SshFanoutNamespace $sshFanout;

    /** `$client->sshKeys` */
    public readonly SshKeysNamespace $sshKeys;

    /** `$client->sshTunnels` */
    public readonly SshTunnelsNamespace $sshTunnels;

    /** `$client->starred` */
    public readonly StarredNamespace $starred;

    /** `$client->status` */
    public readonly StatusNamespace $status;

    /** `$client->statusIncidents` */
    public readonly StatusIncidentsNamespace $statusIncidents;

    /** `$client->statusPages` */
    public readonly StatusPagesNamespace $statusPages;

    /** `$client->storage` */
    public readonly StorageNamespace $storage;

    /** `$client->tagKeys` */
    public readonly TagKeysNamespace $tagKeys;

    /** `$client->tagPolicy` */
    public readonly TagPolicyNamespace $tagPolicy;

    /** `$client->team` */
    public readonly TeamNamespace $team;

    /** `$client->virtualTags` */
    public readonly VirtualTagsNamespace $virtualTags;

    /** `$client->vulnerabilities` */
    public readonly VulnerabilitiesNamespace $vulnerabilities;

    /** `$client->wallboard` */
    public readonly WallboardNamespace $wallboard;

    /** `$client->whoami` */
    public readonly WhoamiNamespace $whoami;

    /** `$client->workflowApprovals` */
    public readonly WorkflowApprovalsNamespace $workflowApprovals;

    /** `$client->workflowSecrets` */
    public readonly WorkflowSecretsNamespace $workflowSecrets;

    /** `$client->workflows` */
    public readonly WorkflowsNamespace $workflows;

    /**
     * @param string|null $apiKey API key or access token, sent as `Authorization: Bearer …`.
     * @param string|null $orgId Default organization id. Every org-scoped call accepts `orgId:`; set it once here and leave it off the call sites.
     * @param string|null $baseUrl Deployment to talk to. Defaults to `https://app.infrawrench.com`.
     * @param array<string, string> $headers Merged into every request; per-call headers win.
     * @param float|null $timeout Seconds to wait per request. No limit by default.
     * @param HttpSender|null $sender Replaces the HTTP layer — for proxies, or for tests.
     */
    public function __construct(
        ?string $apiKey = null,
        ?string $orgId = null,
        ?string $baseUrl = null,
        array $headers = [],
        ?float $timeout = null,
        ?HttpSender $sender = null,
    ) {
        $this->transport = new Transport(
            $apiKey,
            $orgId,
            $baseUrl,
            $headers,
            $timeout,
            $sender,
        );
        $this->accessRequests = new AccessRequestsNamespace($this->transport);
        $this->accessReview = new AccessReviewNamespace($this->transport);
        $this->accounts = new AccountsNamespace($this->transport);
        $this->agent = new AgentNamespace($this->transport);
        $this->agentLink = new AgentLinkNamespace($this->transport);
        $this->agentLinks = new AgentLinksNamespace($this->transport);
        $this->agentRegistrations = new AgentRegistrationsNamespace($this->transport);
        $this->agents = new AgentsNamespace($this->transport);
        $this->aiAttribution = new AiAttributionNamespace($this->transport);
        $this->alertEmail = new AlertEmailNamespace($this->transport);
        $this->alertRules = new AlertRulesNamespace($this->transport);
        $this->apiKeys = new ApiKeysNamespace($this->transport);
        $this->apps = new AppsNamespace($this->transport);
        $this->artifacts = new ArtifactsNamespace($this->transport);
        $this->associations = new AssociationsNamespace($this->transport);
        $this->auditLogs = new AuditLogsNamespace($this->transport);
        $this->auth = new AuthNamespace($this->transport);
        $this->awsPricing = new AwsPricingNamespace($this->transport);
        $this->backups = new BackupsNamespace($this->transport);
        $this->bastions = new BastionsNamespace($this->transport);
        $this->billing = new BillingNamespace($this->transport);
        $this->billingProfiles = new BillingProfilesNamespace($this->transport);
        $this->billingRules = new BillingRulesNamespace($this->transport);
        $this->blastRadius = new BlastRadiusNamespace($this->transport);
        $this->budgets = new BudgetsNamespace($this->transport);
        $this->businessMetrics = new BusinessMetricsNamespace($this->transport);
        $this->calendar = new CalendarNamespace($this->transport);
        $this->carbon = new CarbonNamespace($this->transport);
        $this->changeFreezes = new ChangeFreezesNamespace($this->transport);
        $this->changes = new ChangesNamespace($this->transport);
        $this->chat = new ChatNamespace($this->transport);
        $this->ci = new CiNamespace($this->transport);
        $this->commitments = new CommitmentsNamespace($this->transport);
        $this->compliance = new ComplianceNamespace($this->transport);
        $this->config = new ConfigNamespace($this->transport);
        $this->connect = new ConnectNamespace($this->transport);
        $this->costAlerts = new CostAlertsNamespace($this->transport);
        $this->costAnnotations = new CostAnnotationsNamespace($this->transport);
        $this->costCanvases = new CostCanvasesNamespace($this->transport);
        $this->costCentres = new CostCentresNamespace($this->transport);
        $this->costExports = new CostExportsNamespace($this->transport);
        $this->costReportAnomalyAlerts = new CostReportAnomalyAlertsNamespace($this->transport);
        $this->costReportFolders = new CostReportFoldersNamespace($this->transport);
        $this->costReportNotifications = new CostReportNotificationsNamespace($this->transport);
        $this->costReports = new CostReportsNamespace($this->transport);
        $this->costScenarios = new CostScenariosNamespace($this->transport);
        $this->costVisibility = new CostVisibilityNamespace($this->transport);
        $this->costs = new CostsNamespace($this->transport);
        $this->credentialHygiene = new CredentialHygieneNamespace($this->transport);
        $this->credits = new CreditsNamespace($this->transport);
        $this->crypto = new CryptoNamespace($this->transport);
        $this->currency = new CurrencyNamespace($this->transport);
        $this->customCostSources = new CustomCostSourcesNamespace($this->transport);
        $this->customGraphs = new CustomGraphsNamespace($this->transport);
        $this->dashboardNotifications = new DashboardNotificationsNamespace($this->transport);
        $this->dashboards = new DashboardsNamespace($this->transport);
        $this->dependencyGraph = new DependencyGraphNamespace($this->transport);
        $this->digest = new DigestNamespace($this->transport);
        $this->dns = new DnsNamespace($this->transport);
        $this->docker = new DockerNamespace($this->transport);
        $this->dora = new DoraNamespace($this->transport);
        $this->envFiles = new EnvFilesNamespace($this->transport);
        $this->environmentDiff = new EnvironmentDiffNamespace($this->transport);
        $this->environments = new EnvironmentsNamespace($this->transport);
        $this->eventSubscriptions = new EventSubscriptionsNamespace($this->transport);
        $this->expiring = new ExpiringNamespace($this->transport);
        $this->extendedSupport = new ExtendedSupportNamespace($this->transport);
        $this->git = new GitNamespace($this->transport);
        $this->github = new GithubNamespace($this->transport);
        $this->githubIssues = new GithubIssuesNamespace($this->transport);
        $this->heartbeats = new HeartbeatsNamespace($this->transport);
        $this->hosting = new HostingNamespace($this->transport);
        $this->iac = new IacNamespace($this->transport);
        $this->idleFindings = new IdleFindingsNamespace($this->transport);
        $this->incidents = new IncidentsNamespace($this->transport);
        $this->instancePricing = new InstancePricingNamespace($this->transport);
        $this->invitations = new InvitationsNamespace($this->transport);
        $this->invoices = new InvoicesNamespace($this->transport);
        $this->issueWebhooks = new IssueWebhooksNamespace($this->transport);
        $this->jira = new JiraNamespace($this->transport);
        $this->jitAccess = new JitAccessNamespace($this->transport);
        $this->k8sEfficiencyReports = new K8sEfficiencyReportsNamespace($this->transport);
        $this->kv = new KvNamespace($this->transport);
        $this->leakedSecrets = new LeakedSecretsNamespace($this->transport);
        $this->leases = new LeasesNamespace($this->transport);
        $this->linear = new LinearNamespace($this->transport);
        $this->live = new LiveNamespace($this->transport);
        $this->logWorkspaces = new LogWorkspacesNamespace($this->transport);
        $this->managedAccounts = new ManagedAccountsNamespace($this->transport);
        $this->metricAlerts = new MetricAlertsNamespace($this->transport);
        $this->migrationEstimates = new MigrationEstimatesNamespace($this->transport);
        $this->moment = new MomentNamespace($this->transport);
        $this->msteams = new MsteamsNamespace($this->transport);
        $this->networkFlows = new NetworkFlowsNamespace($this->transport);
        $this->offboardings = new OffboardingsNamespace($this->transport);
        $this->onCall = new OnCallNamespace($this->transport);
        $this->orgs = new OrgsNamespace($this->transport);
        $this->orphans = new OrphansNamespace($this->transport);
        $this->ownership = new OwnershipNamespace($this->transport);
        $this->pages = new PagesNamespace($this->transport);
        $this->pagingIncidents = new PagingIncidentsNamespace($this->transport);
        $this->pagingProviders = new PagingProvidersNamespace($this->transport);
        $this->pagingWebhooks = new PagingWebhooksNamespace($this->transport);
        $this->ping = new PingNamespace($this->transport);
        $this->posture = new PostureNamespace($this->transport);
        $this->prChecks = new PrChecksNamespace($this->transport);
        $this->priceCatalog = new PriceCatalogNamespace($this->transport);
        $this->probes = new ProbesNamespace($this->transport);
        $this->products = new ProductsNamespace($this->transport);
        $this->profile = new ProfileNamespace($this->transport);
        $this->providerOauth = new ProviderOauthNamespace($this->transport);
        $this->queryMonitors = new QueryMonitorsNamespace($this->transport);
        $this->quotas = new QuotasNamespace($this->transport);
        $this->resourceReports = new ResourceReportsNamespace($this->transport);
        $this->resources = new ResourcesNamespace($this->transport);
        $this->rightsizing = new RightsizingNamespace($this->transport);
        $this->runbooks = new RunbooksNamespace($this->transport);
        $this->savedCostFilters = new SavedCostFiltersNamespace($this->transport);
        $this->savings = new SavingsNamespace($this->transport);
        $this->savingsViews = new SavingsViewsNamespace($this->transport);
        $this->schedules = new SchedulesNamespace($this->transport);
        $this->scorecards = new ScorecardsNamespace($this->transport);
        $this->search = new SearchNamespace($this->transport);
        $this->seats = new SeatsNamespace($this->transport);
        $this->services = new ServicesNamespace($this->transport);
        $this->sessionRecordings = new SessionRecordingsNamespace($this->transport);
        $this->sftp = new SftpNamespace($this->transport);
        $this->sharedConsoles = new SharedConsolesNamespace($this->transport);
        $this->sharing = new SharingNamespace($this->transport);
        $this->slack = new SlackNamespace($this->transport);
        $this->slos = new SlosNamespace($this->transport);
        $this->sql = new SqlNamespace($this->transport);
        $this->sshFanout = new SshFanoutNamespace($this->transport);
        $this->sshKeys = new SshKeysNamespace($this->transport);
        $this->sshTunnels = new SshTunnelsNamespace($this->transport);
        $this->starred = new StarredNamespace($this->transport);
        $this->status = new StatusNamespace($this->transport);
        $this->statusIncidents = new StatusIncidentsNamespace($this->transport);
        $this->statusPages = new StatusPagesNamespace($this->transport);
        $this->storage = new StorageNamespace($this->transport);
        $this->tagKeys = new TagKeysNamespace($this->transport);
        $this->tagPolicy = new TagPolicyNamespace($this->transport);
        $this->team = new TeamNamespace($this->transport);
        $this->virtualTags = new VirtualTagsNamespace($this->transport);
        $this->vulnerabilities = new VulnerabilitiesNamespace($this->transport);
        $this->wallboard = new WallboardNamespace($this->transport);
        $this->whoami = new WhoamiNamespace($this->transport);
        $this->workflowApprovals = new WorkflowApprovalsNamespace($this->transport);
        $this->workflowSecrets = new WorkflowSecretsNamespace($this->transport);
        $this->workflows = new WorkflowsNamespace($this->transport);
    }
}
