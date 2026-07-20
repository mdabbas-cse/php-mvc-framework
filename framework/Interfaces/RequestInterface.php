<?php

namespace LaraCore\Framework\Interfaces;

interface RequestInterface
{
  /**
   * Uri which is used to get the uri
   * @return string
   */
  public function uri(): string;

  /**
   * Method which is used to get the method
   * @return string
   */
  public function method(): string;

  /**
   * All which is used to get all the request
   * @return array
   */
  public function all(): array;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isPost(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isGet(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isPut(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isDelete(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isPatch(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isOptions(): bool;

  /**
   * Get which is used to get the request
   * @return bool
   */
  public function isHead(): bool;

  /**
   * Reads the "Authorization: Bearer <token>" header
   *
   * @return string|null null when the header is missing entirely,
   *                      empty string when present but not a valid Bearer token,
   *                      otherwise the token value.
   */
  public function isHttpAuthorizedOrFail();

  /**
   * @method for set json header
   * @return void
   */
  public function setJsonHeader();

  /**
   * @method for setUnauthorized header
   * @return void
   */
  public function setUnauthorizedHeader();
}
