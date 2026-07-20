<?php

namespace LaraCore\Framework\Interfaces;

interface ResponseInterface
{
  /**
   * @method for redirect to another page
   * @param $url
   * @param $statusCode
   */
  public function redirect($url = '/', $statusCode = null);

  /**
   * @method for json response
   * @param $data
   * @param $statusCode
   */
  public function json($data, $statusCode = 200);

  /**
   * @method for route name
   *
   * @param $name
   * @param $params
   * @return void
   */
  public function route($name, $params = []);

  /**
   * @json response
   *
   * @param $data
   * @param $statusCode
   * @return void
   */
  public function jsonResponse($data, $statusCode = 200);
}
